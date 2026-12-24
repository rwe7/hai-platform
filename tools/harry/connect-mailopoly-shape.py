#!/usr/bin/env python3
"""Register a short-lived endpoint for the synthetic envelope test only."""
import importlib.util
from pathlib import Path
import sys

def main():
    path = Path(__file__).with_name("connect-mailopoly-probe.py")
    spec = importlib.util.spec_from_file_location("harry_probe", path)
    module = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(module)
    module.STACK = "harry-feedback-shape"
    try:
        module.email_probe()
    except module.Stop as exc:
        print("STOP:", str(exc))
        return 1
    except Exception as exc:
        print("STOP: unexpected", type(exc).__name__)
        return 1
    return 0

if __name__ == "__main__":
    sys.exit(main())
