# ADR-0009 Static prototype internationalization

Status: Accepted
Date: 2026-12-24

## Context

The international HAI community includes German, English and Dutch speakers.
A consistent, recognizable event page should be available in each language.
The prototype is published on GitHub Pages and has no production authentication
or profile persistence.

## Decision

Use one canonical English HTML export and one version-controlled dictionary of
German and Dutch text. The Pages generation step attaches shared localization
assets to every rendered page (including public documentation). The selector
appears above the content, uses native language names, and updates the current
DOM in place. The explicit choice is stored as a language code in browser
storage; URL parameters carry it across internal links even when storage is
unavailable. The initial language follows browser preferences, falling back
to English. The profile screens show the same preference as a demo field.

English remains the canonical language of the Git project documentation, issue
titles and feedback discussions. Juno can accept feedback in all three languages
and prepare English topics. The English workshop source and translations are
maintained together; a missing entry must be reviewed before release. A
workshop's actual spoken language is distinct from the interface language.
No translation API, real personal data or additional external service is
introduced.

## Consequences

The exported HTML and shared dictionary can evolve independently of the
production HumHub view layer. Switching language does not replace the page or
erase edited input and expanded sections. Translate public documentation from
its English source during release preparation, and review meaning in context.
No translation of the external feedback portal or binary PDF is promised.
Production internationalization will use the production framework's native
locale and translation facilities rather than the prototype's DOM adapter.
