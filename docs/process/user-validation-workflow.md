# User validation workflow

## Purpose

User validation is **learning**, not feature collection.

We observe whether the product philosophy is understood from experience,
then improve the prototype based on behaviour — not wish-lists.

## Cycle

```text
Prototype
    ↓
Observe
    ↓
Collect findings
    ↓
Cluster findings
    ↓
Prioritize
    ↓
Prototype improvements
    ↓
Repeat
```

### 1. Prototype

Ship a coherent build suitable for observation (currently static on
GitHub Pages). Freeze features for the round.

### 2. Observe

Run sessions with the [user-validation kit](../user-validation/README.md).
Moderator stays quiet; participant explores naturally.

### 3. Collect findings

Use observation sheets and interview notes the same day.

### 4. Cluster findings

Group into:

- **Conceptual** — wrong mental model of the product  
- **Usability** — understood intent, struggled with surface  
- **Feature requests** — park; do not drive the next sprint by default  

### 5. Prioritize

Highest priority: conceptual gaps that block “one Event Page / recognize.”  
Then usability that prevents seeing the story.  
Features last (or never, in this phase).

### 6. Prototype improvements

Change emphasis, wording, layout consistency, or focus — only as needed
to repair understanding. Re-export static site. Redeploy.

### 7. Repeat

New round with the same goals until the philosophy lands reliably.

## Anti-patterns

- Turning every quote into a backlog ticket  
- Explaining PDRs to participants  
- Adding features “while we’re at it”  
- Optimizing for delight before recognition  

## Related

- [user-validation/](../user-validation/)  
- [user-validation-guide.md](../reviews/user-validation-guide.md)  
- [deployment/github-pages.md](../deployment/github-pages.md)  
