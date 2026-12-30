---
trigger: always_on
description: Mandatory always-on Graphify knowledge graph usage for every task, exploration, architecture question, and code modification.
---

## graphify (WAJIB DIGUNAKAN DI SETIAP SAAT)

Graphify MUST be used at ALL times on every coding, exploration, architecture, debugging, impact analysis, and modification task in this workspace.

### Installed Tool Paths (Windows)
- CLI binary: `C:\Users\tiokr\.local\bin\graphify.exe` (also available as `graphify` when on `PATH`)
- Tool Python: `C:\Users\tiokr\AppData\Roaming\uv\tools\graphifyy\Scripts\python.exe`
- Windows Skill: `C:\Users\tiokr\.agents\skills\graphify\SKILL.md`

### Mandatory Rules
1. **Auto-build if missing:** If `graphify-out/graph.json` does not exist yet in the active workspace, build the graph first following the `graphify` skill (`SKILL.md`) before exploring raw source files.
2. **Graph first, ALWAYS:** When `graphify-out/graph.json` exists, query the graph BEFORE running `grep`, `find`, or `read_file` on raw source files:
   - Precise structural lookups (terse `file:line` output):
     - `C:\Users\tiokr\.local\bin\graphify.exe def NAME` — definition location
     - `C:\Users\tiokr\.local\bin\graphify.exe callers NAME` / `callees NAME` (add `--depth 3` for transitive callers)
     - `C:\Users\tiokr\.local\bin\graphify.exe chain FROM TO` — call path between two symbols
     - `C:\Users\tiokr\.local\bin\graphify.exe importers FILE` — files importing a module/file
     - `C:\Users\tiokr\.local\bin\graphify.exe tests NAME` — test files covering a symbol
     - `C:\Users\tiokr\.local\bin\graphify.exe outline FILE` — symbol outline with line numbers
   - Note: `graphify callers` already cross-checks with `rg`; do not grep again to confirm it.
   - Broad cross-file / architecture questions:
     - `C:\Users\tiokr\.local\bin\graphify.exe query "<question>"` (add `--dfs` or `--budget N` as needed)
     - `C:\Users\tiokr\.local\bin\graphify.exe path "<A>" "<B>"`
     - `C:\Users\tiokr\.local\bin\graphify.exe explain "<concept>"`
     - `C:\Users\tiokr\.local\bin\graphify.exe section "<heading>"` (for Markdown headings without opening the whole `.md`)
3. **Wiki & report usage:**
   - If `graphify-out/wiki/index.md` exists, navigate it before opening raw files.
   - Read `graphify-out/GRAPH_REPORT.md` for broad architecture review or when `query`/`path`/`explain` do not return enough context.
4. **Subagent rule:** Every subagent spawned for codebase research, review, or editing MUST be explicitly instructed in its prompt to query `graphify-out/graph.json` first.
5. **Mandatory post-edit sync:** After creating, editing, or deleting any code files in a session, ALWAYS run:
   - `C:\Users\tiokr\.local\bin\graphify.exe update .`
   so `graphify-out/` stays current at all times (AST-only, no API cost).
