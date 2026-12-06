# SupportedLanguages

Limits the languages users can select in their preferences. This allows wiki admins using `$wgLocalisationCacheConf['manualRecache']` to limit the amount of languages they need to regenerate.

## Configuration

- `$wgSupportedLanguagesList`: Array of supported language codes. By default, all are supported.
