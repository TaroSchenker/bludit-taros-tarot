# Daily Tarot Card Plugin for Bludit

A 100% self-contained, offline Bludit 3.x sidebar plugin that displays a deterministic daily Rider-Waite-Smith tarot card (plus optional instant client-side shuffle) with upright and reversed keywords and core meanings.

## Features

- **100% Offline & Standalone:** Complete 78-card Rider-Waite-Smith deck bundled in `data/cards.json`. Makes zero external network requests, loads zero third-party scripts or CDNs, and requires no accounts or API keys.
- **Server-Side Daily Draw:** Renders today's UTC daily card immediately in PHP so visitors see the card even with JavaScript disabled.
- **Configurable in Bludit Admin:** Customize the widget title, choose between Midnight Indigo (dark) and Warm Parchment (light) themes, toggle reversed cards on/off, and toggle the "Draw Another Card" button.
- **Clean Frontend Output:** Adds no external branding banners or unsolicited links to your visitors' pages.

## Installation

1. Download `taros-tarot-daily-card-1.0.0.zip` from [Releases](https://github.com/TaroSchenker/bludit-taros-tarot/releases/latest).
2. Extract the `taros-tarot-daily-card/` folder into your Bludit `bl-plugins/` directory.
3. Open **Admin Panel -> Plugins**, activate **Daily Tarot Card**, and configure your theme and title.

## Maintainer & Resources

- Maintainer: [Taro's Tarot](https://tarostarot.com/)
- Full 78-Card Meanings Reference: https://tarostarot.com/tarot-card-meanings
- License: MIT
