---
section: Changed
---
Cap the Field Guard MCP submodule's MCP Sentinel dependency at
`>=2.22.0, <3.0.0` so Drupal cannot enable it on untested Sentinel 3.x.
The constraint matches Composer suggest and the GitHub CI pin (`^2.22`).
