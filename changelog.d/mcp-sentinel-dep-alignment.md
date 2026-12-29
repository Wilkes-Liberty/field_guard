---
section: Changed
---
The optional MCP submodule supports MCP Sentinel 2.22 or later and 3.x
(`>=2.22.0, <4.0.0`), and CI tests both. The tools are unchanged. CI installs
`drupal/core` in place of `drupal/core-recommended`, which pins a
`masterminds/html5` version that Composer blocks over security advisories.
