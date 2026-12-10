# Changelog

## [0.3.0-beta.1](https://github.com/amritk/dev-php/compare/v0.3.0-beta...v0.3.0-beta.1) (2026-12-10)


### Chores

* **api:** update generated SDK content ([84edf69](https://github.com/amritk/dev-php/commit/84edf6968625d7ea9e0b2f515c81029cecbba0cc))
* **api:** update SDK repository content ([66f070b](https://github.com/amritk/dev-php/commit/66f070bd0e0c687ae17533f532b5a31419b5dbeb))
* **api:** update SDK repository content ([805fc08](https://github.com/amritk/dev-php/commit/805fc081d6d989941bda54ff8ce1597863bf27fc))
* **api:** update SDK repository content ([494f5ef](https://github.com/amritk/dev-php/commit/494f5ef0b8831bef3d7134b791e7eb031705c76c))

## [0.3.0-beta](https://github.com/amritk/dev-php/compare/v0.2.2...v0.3.0-beta) (2026-12-10)


### ⚠ BREAKING CHANGES

* **api:** 3 breaking changes to the SDK surface.
    - enum-values `post /celestial-bodies body.type` — enum values differ (breaking: new enum value; breaks exhaustive switches and matches)
    - request-shape `post /celestial-bodies body.id` — field only in before (breaking: the new snapshot no longer has it)
    - request-shape `post /celestial-bodies body.id` — field only in before (breaking: the new snapshot no longer has it)

### Features

* **api:** update SDK surface (7 changes) ([bb28cd7](https://github.com/amritk/dev-php/commit/bb28cd7e9ef7b27154a661948ccee4ff5eb3a51f))

## [0.2.2](https://github.com/amritk/dev-php/compare/v0.2.1...v0.2.2) (2026-12-10)


### Bug Fixes

* qa release check for a squash merge ([2a9e11e](https://github.com/amritk/dev-php/commit/2a9e11e62860dc7662446767e9c1fe88439d2d7a))

## [0.2.1](https://github.com/amritk/dev-php/compare/v0.2.0...v0.2.1) (2026-12-10)


### Bug Fixes

* qa release check for the platform cut ([c95e5e1](https://github.com/amritk/dev-php/commit/c95e5e17b1f85e128c8cec71c5516657102f40a7))

## [0.2.0](https://github.com/amritk/dev-php/compare/v0.1.0...v0.2.0) (2026-10-19)


### ⚠ BREAKING CHANGES

* **api:** Renamed SDK from `DemoApiScalarGalaxy` to `ScalarGalaxy`.

### Features

* **api:** initial SDK generation ([bcead19](https://github.com/amritk/dev-php/commit/bcead1985751fd3a4dc5152ef1089421a4cbb4b9))
* **api:** update SDK name (+1 more change) ([670be2a](https://github.com/amritk/dev-php/commit/670be2ac223b3565c9b02dc435efdde71dc0028c))


### Chores

* **api:** regenerate SDK ([1ef5290](https://github.com/amritk/dev-php/commit/1ef5290c3a43f4aeaf9cbd1c65f7c550721b6c84))
* **api:** regenerate SDK ([9a89510](https://github.com/amritk/dev-php/commit/9a8951054f4f4a6b5a0f3e4de89e49de3f5afe60))
* **api:** update generated SDK content ([c55663a](https://github.com/amritk/dev-php/commit/c55663add8144169fd394bc90b7fac066862d27b))
