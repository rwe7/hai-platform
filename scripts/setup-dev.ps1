#Requires -Version 5.1
<#
.SYNOPSIS
    Sets up the hai-platform local development environment.

.DESCRIPTION
    Checks out HumHub, installs Composer dependencies, writes local configuration,
    optionally clones devtools, prints an Apache checklist, and validates the setup.

    Safe to re-run: existing HumHub checkout and database are preserved unless -Force
    or -FreshHumHub is specified.

.PARAMETER HumHubVersion
    HumHub release tag to install. Default: v1.18.3 (matches the current database schema).

.PARAMETER FreshHumHub
    Remove humhub/ and clone HumHub again.

.PARAMETER SkipHumHubCheckout
    Skip HumHub git operations.

.PARAMETER SkipComposer
    Skip composer install.

.PARAMETER SkipDevtools
    Skip cloning humhub-contrib/devtools into modules/devtools.

.PARAMETER SkipValidation
    Skip post-setup validation checks.

.PARAMETER DbName
    MySQL database name. Default: hai_platform

.PARAMETER DbUser
    MySQL user. Default: root

.PARAMETER DbPassword
    MySQL password. Default: empty (typical XAMPP default).

.PARAMETER SiteHost
    Local hostname. Default: hai-platform.local

.EXAMPLE
    .\scripts\setup-dev.ps1

.EXAMPLE
    .\scripts\setup-dev.ps1 -FreshHumHub -DbPassword "secret"
#>
[CmdletBinding()]
param(
    [string]$HumHubVersion = "v1.18.3",
    [string]$HumHubRepo = "https://github.com/humhub/humhub.git",
    [string]$DevtoolsRepo = "https://github.com/humhub-contrib/devtools.git",
    [string]$DbName = "hai_platform",
    [string]$DbUser = "root",
    [string]$DbPassword = "",
    [string]$SiteHost = "hai-platform.local",
    [switch]$FreshHumHub,
    [switch]$SkipHumHubCheckout,
    [switch]$SkipComposer,
    [switch]$SkipDevtools,
    [switch]$SkipValidation
)

Set-StrictMode -Version Latest
$ErrorActionPreference = "Stop"

# ---------------------------------------------------------------------------
# Helpers
# ---------------------------------------------------------------------------

function Write-Step([string]$Message) {
    Write-Host ""
    Write-Host "==> $Message" -ForegroundColor Cyan
}

function Write-Ok([string]$Message) {
    Write-Host "    OK  $Message" -ForegroundColor Green
}

function Write-Warn([string]$Message) {
    Write-Host "    WARN  $Message" -ForegroundColor Yellow
}

function Write-Fail([string]$Message) {
    Write-Host "    FAIL  $Message" -ForegroundColor Red
}

function Test-CommandExists([string]$Name) {
    return $null -ne (Get-Command $Name -ErrorAction SilentlyContinue)
}

function Invoke-External {
    param(
        [Parameter(Mandatory)][string]$FilePath,
        [string[]]$ArgumentList = @()
    )
    & $FilePath @ArgumentList
    if ($LASTEXITCODE -ne 0) {
        throw "Command failed ($LASTEXITCODE): $FilePath $($ArgumentList -join ' ')"
    }
}

function Convert-ToUnixPath([string]$Path) {
    return ($Path -replace '\\', '/')
}

function Get-RepoRoot {
    $root = Resolve-Path (Join-Path $PSScriptRoot "..")
    return $root.Path
}

function Test-HumHubInstalled([string]$HumHubPath) {
    return (Test-Path (Join-Path $HumHubPath "index.php")) -and
           (Test-Path (Join-Path $HumHubPath "composer.json"))
}

function Get-MySqlCliPath {
    $candidates = @(
        "C:\xampp\mysql\bin\mysql.exe",
        "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe",
        "C:\Program Files\MariaDB 10.11\bin\mysql.exe"
    )
    foreach ($candidate in $candidates) {
        if (Test-Path $candidate) { return $candidate }
    }
    return $null
}

function Invoke-MySqlQuery {
    param(
        [Parameter(Mandatory)][string]$Query,
        [string]$Database = ""
    )
    $mysql = Get-MySqlCliPath
    if (-not $mysql) {
        throw "mysql client not found. Install XAMPP/MySQL or add mysql to PATH."
    }

    $args = @("-u", $DbUser)
    if ($DbPassword) {
        $args += @("-p$DbPassword")
    }
    if ($Database) {
        $args += $Database
    }
    $args += @("-N", "-e", $Query)

    $output = & $mysql @args 2>&1
    if ($LASTEXITCODE -ne 0) {
        throw "MySQL query failed: $output"
    }
    return ($output | Out-String).Trim()
}

function Write-ApacheChecklist {
    param(
        [string]$RepoRoot,
        [string]$HostName
    )

    $docRoot = Convert-ToUnixPath (Join-Path $RepoRoot "humhub")
    $vhostSnippet = @"
<VirtualHost *:80>
    ServerName $HostName
    DocumentRoot "$docRoot"

    <Directory "$docRoot">
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog "logs/hai-platform-error.log"
    CustomLog "logs/hai-platform-access.log" common
</VirtualHost>
"@

    Write-Step "Apache configuration checklist"
    Write-Host @"

Manual steps (requires Administrator):

  1. Enable vhosts in httpd.conf:
       Include conf/extra/httpd-vhosts.conf

  2. Add this VirtualHost block (e.g. in conf/extra/httpd-vhosts.conf):

$vhostSnippet

  3. Add to C:\Windows\System32\drivers\etc\hosts:
       127.0.0.1  $HostName

  4. Restart Apache from the XAMPP Control Panel.

  5. Open: http://$HostName

"@
}

# ---------------------------------------------------------------------------
# Setup
# ---------------------------------------------------------------------------

$RepoRoot = Get-RepoRoot
$HumHubPath = Join-Path $RepoRoot "humhub"
$ModulesPath = Join-Path $RepoRoot "modules"
$DevtoolsPath = Join-Path $ModulesPath "devtools"
$EnvFile = Join-Path $HumHubPath ".env"
$Failures = @()

Write-Host ""
Write-Host "hai-platform development setup" -ForegroundColor White
Write-Host "Repository: $RepoRoot"
Write-Host "HumHub:     $HumHubVersion"

# --- Prerequisites ----------------------------------------------------------

Write-Step "Checking prerequisites"

if (-not (Test-CommandExists "git")) {
    throw "git is required but not found in PATH."
}
Write-Ok "git"

if (-not (Test-CommandExists "composer")) {
    throw "composer is required but not found in PATH."
}
Write-Ok "composer"

if (-not (Test-CommandExists "php")) {
    throw "php is required but not found in PATH."
}

$phpVersion = (php -r "echo PHP_VERSION;").Trim()
$phpMajorMinor = [version]($phpVersion -replace '^(\d+\.\d+).*', '$1')
if ($phpMajorMinor -lt [version]"8.2") {
    throw "PHP 8.2+ is required (found $phpVersion). HumHub 1.18 needs PHP 8.2."
}
Write-Ok "php $phpVersion"

$mysqlCli = Get-MySqlCliPath
if ($mysqlCli) {
    Write-Ok "mysql ($mysqlCli)"
} else {
    Write-Warn "mysql client not found - database validation will be limited"
}

# --- HumHub checkout --------------------------------------------------------

if (-not $SkipHumHubCheckout) {
    Write-Step "Checking out HumHub $HumHubVersion"

    if ($FreshHumHub -and (Test-Path $HumHubPath)) {
        Write-Warn "Removing existing humhub/ (-FreshHumHub)"
        Remove-Item $HumHubPath -Recurse -Force
    }

    if (Test-HumHubInstalled $HumHubPath) {
        Write-Ok "HumHub already present at humhub/ - skipping clone"
    } else {
        if (Test-Path $HumHubPath) {
            Write-Warn "humhub/ exists but is incomplete - removing and re-cloning"
            Remove-Item $HumHubPath -Recurse -Force
        }

        Invoke-External -FilePath "git" -ArgumentList @(
            "clone", "--depth", "1", "--branch", $HumHubVersion,
            $HumHubRepo, $HumHubPath
        )
        Write-Ok "Cloned HumHub $HumHubVersion"
    }
} else {
    Write-Warn "Skipped HumHub checkout"
}

if (-not (Test-HumHubInstalled $HumHubPath)) {
    throw "HumHub is not installed at humhub/. Run without -SkipHumHubCheckout."
}

# --- Composer ---------------------------------------------------------------

if (-not $SkipComposer) {
    Write-Step "Installing Composer dependencies"
    Push-Location $HumHubPath
    try {
        if (Test-Path (Join-Path $HumHubPath "protected\vendor\autoload.php")) {
            Write-Ok "vendor/ already present - running composer install to verify"
        }
        Invoke-External -FilePath "composer" -ArgumentList @("install", "--no-interaction")
        Write-Ok "Composer dependencies installed"
    } finally {
        Pop-Location
    }
} else {
    Write-Warn "Skipped Composer install"
}

# --- Local configuration ----------------------------------------------------

Write-Step "Writing HumHub local configuration"

$modulesUnixPath = Convert-ToUnixPath $ModulesPath
$envContent = @"
# Generated by scripts/setup-dev.ps1 - do not commit (humhub/ is gitignored)
HUMHUB_DEBUG=true

HUMHUB_CONFIG__COMPONENTS__DB__DSN="mysql:host=localhost;dbname=$DbName"
HUMHUB_CONFIG__COMPONENTS__DB__USERNAME="$DbUser"
HUMHUB_CONFIG__COMPONENTS__DB__PASSWORD="$DbPassword"

HUMHUB_CONFIG__PARAMS__MODULE_AUTOLOAD_PATHS=["$modulesUnixPath"]

HUMHUB_CONFIG__COMPONENTS__URL_MANAGER__SHOW_SCRIPT_NAME=false
HUMHUB_CONFIG__COMPONENTS__URL_MANAGER__ENABLE_PRETTY_URL=true
"@

Set-Content -Path $EnvFile -Value $envContent -Encoding UTF8
Write-Ok "Wrote humhub/.env"

# --- Filesystem -------------------------------------------------------------

Write-Step "Preparing HumHub filesystem"

$htaccessDist = Join-Path $HumHubPath ".htaccess.dist"
$htaccess = Join-Path $HumHubPath ".htaccess"
if (Test-Path $htaccessDist) {
    Copy-Item $htaccessDist $htaccess -Force
    Write-Ok "Copied .htaccess.dist -> .htaccess"
}

foreach ($dir in @("uploads", "protected\runtime")) {
    $full = Join-Path $HumHubPath $dir
    if (-not (Test-Path $full)) {
        New-Item -ItemType Directory -Path $full -Force | Out-Null
        Write-Ok "Created $dir/"
    } else {
        Write-Ok "$dir/ exists"
    }
}

# --- Devtools module --------------------------------------------------------

if (-not $SkipDevtools) {
    Write-Step "Checking devtools module"

    if (Test-Path (Join-Path $DevtoolsPath "config.php")) {
        Write-Ok "modules/devtools/ already present"
    } else {
        New-Item -ItemType Directory -Path $ModulesPath -Force | Out-Null
        Invoke-External -FilePath "git" -ArgumentList @(
            "clone", "--depth", "1", $DevtoolsRepo, $DevtoolsPath
        )
        Write-Ok "Cloned humhub-contrib/devtools into modules/devtools/"
    }
} else {
    Write-Warn "Skipped devtools clone"
}

# --- Apache checklist -------------------------------------------------------

Write-ApacheChecklist -RepoRoot $RepoRoot -HostName $SiteHost

# --- Validation -------------------------------------------------------------

if (-not $SkipValidation) {
    Write-Step "Validating setup"

    # Database
    if ($mysqlCli) {
        try {
            $dbExists = Invoke-MySqlQuery -Query "SHOW DATABASES LIKE '$DbName';"
            if ($dbExists -match $DbName) {
                Write-Ok "Database '$DbName' exists"

                $state = Invoke-MySqlQuery -Query `
                    "SELECT value FROM setting WHERE name='humhub\\components\\InstallationState';" `
                    -Database $DbName
                if ($state -eq "3") {
                    Write-Ok "HumHub installation state: installed"
                } elseif ($state) {
                    Write-Warn "HumHub installation state: $state (expected 3 for existing install)"
                } else {
                    Write-Warn "Database exists but HumHub is not installed yet"
                    Write-Host ""
                    Write-Host "    First-time database setup:"
                    Write-Host "      1. Complete Apache/hosts steps above"
                    Write-Host "      2. Open http://$SiteHost in your browser"
                    Write-Host "      3. Run the HumHub web installer (creates schema in '$DbName')"
                    Write-Host "      4. Re-run this script to validate"
                    Write-Host ""
                }
            } else {
                Write-Warn "Database '$DbName' does not exist yet"
                Write-Host ""
                Write-Host "    Create the database, then either:"
                Write-Host "      A) Open http://$SiteHost and run the HumHub web installer, or"
                Write-Host "      B) Create DB: CREATE DATABASE $DbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
                Write-Host ""
            }
        } catch {
            Write-Fail "Database check: $($_.Exception.Message)"
            $Failures += "database"
        }
    }

    # Yii CLI
    try {
        Push-Location $HumHubPath
        $migrateOutput = & php protected/yii migrate/up --interactive=0 2>&1 | Out-String
        if ($migrateOutput -match "No new migrations found") {
            Write-Ok "Migrations up to date"
        } elseif ($migrateOutput -match "Applying migration") {
            Write-Ok "Pending migrations applied"
        } elseif ($migrateOutput -match "Connection refused|Access denied|Unknown database") {
            Write-Warn "Yii CLI could not connect to database - configure MySQL first"
            $Failures += "yii-db"
        } else {
            Write-Warn "Migration check returned: $($migrateOutput.Trim())"
        }
    } catch {
        Write-Fail "Yii CLI: $($_.Exception.Message)"
        $Failures += "yii"
    } finally {
        Pop-Location
    }

    # HTTP
    try {
        $uri = "http://127.0.0.1/"
        $response = Invoke-WebRequest -Uri $uri -Headers @{ Host = $SiteHost } `
            -UseBasicParsing -TimeoutSec 30
        if ($response.StatusCode -eq 200) {
            Write-Ok "HTTP 200 from $SiteHost (via 127.0.0.1)"
            if ($response.Content -match '(?s)<title>([^<]+)</title>') {
                Write-Ok "Page title: $($Matches[1])"
            }
        } else {
            Write-Warn "HTTP $($response.StatusCode) from $SiteHost"
            $Failures += "http"
        }
    } catch {
        Write-Warn "HTTP check failed: $($_.Exception.Message)"
        Write-Host "    Complete the Apache checklist above and restart Apache."
        $Failures += "http"
    }

    # Apache process
    if (Get-Process httpd -ErrorAction SilentlyContinue) {
        Write-Ok "Apache (httpd) is running"
    } else {
        Write-Warn "Apache does not appear to be running"
    }

    # hosts file
    $hostsPath = "$env:SystemRoot\System32\drivers\etc\hosts"
    $hostsContent = Get-Content $hostsPath -ErrorAction SilentlyContinue
    if ($hostsContent -match [regex]::Escape($SiteHost)) {
        Write-Ok "hosts file contains $SiteHost"
    } else {
        Write-Warn "hosts file missing entry for $SiteHost"
    }
}

# --- Summary ----------------------------------------------------------------

Write-Step "Setup complete"

Write-Host "Next steps:"
Write-Host "  * Custom modules live in modules/ (loaded automatically via humhub/.env)"
Write-Host "  * Enable modules in HumHub: Administration -> Modules"
Write-Host "  * Documentation: PROJECT.md, AGENTS.md, docs/README.md"
Write-Host ""

if ($Failures.Count -gt 0) {
    Write-Warn "Some validation checks did not pass: $($Failures -join ', ')"
    Write-Host "Fix the Apache/MySQL items above, then re-run: .\scripts\setup-dev.ps1"
    exit 1
}

Write-Ok "All validation checks passed"
exit 0
