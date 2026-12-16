# Changelog

## 2.0.0-beta.1 - 2026-12-16

The first release for Craft CMS 6. It requires Craft 6 and does not install on Craft 5: stay on 1.1.x for Craft 5. Craft 6 is itself in beta, so this release is a beta too. No schema change: stored map values are the same as in 1.1.0.

### Changed
- Requires Craft CMS 6.0.0-beta.1 or later, `craftcms/yii2-adapter`, and PHP 8.5.
- Proximity queries use Craft 6's field-level query hook.
- The default latitude and longitude settings are text inputs that accept decimals. On Craft 6 a number input accepted only whole steps from the stored value.

### Fixed
- A save with an invalid map point or GeoJSON value no longer clears the stored value without a warning. The save now fails with a field error. This also affected Craft 5.
- Field settings such as the maximum zoom and the feature limit are validated on Craft 6.
- The plugin settings screen shows which value is wrong.
- `craft.cartograph.near()` works on Craft 6.
- GraphQL GeoJSON scalars work with Craft 6's graphql-php.
- The Map Point field icon no longer returns 404 in the Craft 6 control panel.

## 1.1.0 - 2026-11-08

### Added
- Map Point and GeoJSON fields describe their value schema to Craft 5.12’s MCP server. A point is a GeoJSON Point (longitude, then latitude). Older Craft is unchanged.

## 1.0.0 - 2026-05-12

Initial release