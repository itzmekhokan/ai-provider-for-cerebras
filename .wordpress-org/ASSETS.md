# WordPress.org listing assets

These images are **not** part of the plugin ZIP (they're excluded via
`.distignore`). After the plugin is approved they go into the SVN `assets/`
directory — or are auto-deployed from this `.wordpress-org/` folder if you use
the 10up `action-wordpress-plugin-deploy` GitHub Action. They control how the
listing looks at `https://wordpress.org/plugins/ai-provider-for-cerebras/`.

## Source logo

All assets are derived from the **official Cerebras logo** (concentric orange
arcs with a bold "C", `#F15A29`). Master source: `assets/images/cerebras.png`
(also used as the provider logo shown in the AI Client / Connectors interface).

## Icon

| File | Size | Notes |
|---|---|---|
| `icon-256x256.png` | 256 × 256 | Retina icon (official Cerebras logo). |
| `icon-128x128.png` | 128 × 128 | Search-results / card icon. |

No `icon.svg` is provided — WP.org prefers an `icon.svg` when present, so it is
intentionally omitted here to ensure the official-logo PNGs are served.

Regenerate from the source logo (macOS):

```bash
cd .wordpress-org
for s in 256 128; do cp ../assets/images/cerebras.png icon-${s}x${s}.png && sips -z $s $s icon-${s}x${s}.png; done
```

## Banner

| File | Size | Notes |
|---|---|---|
| `banner.svg` | vector | Master (viewBox 1544×500); embeds the logo PNG + wordmark. |
| `banner-1544x500.png` | 1544 × 500 | Retina banner. |
| `banner-772x250.png` | 772 × 250 | Standard banner. |

The official Cerebras logo on the left + "AI Provider for Cerebras" wordmark with
an orange accent underline + tagline + feature subline, on a light warm-white
background that blends with the logo's backing. Legible at 772px.

Re-rasterize after editing `banner.svg` (macOS; qlmanage pads to a square, so
crop back to the exact size):

```bash
cd .wordpress-org
qlmanage -t -s 1544 -o . banner.svg && mv banner.svg.png banner-1544x500.png && sips -c 500 1544 banner-1544x500.png
qlmanage -t -s 772  -o . banner.svg && mv banner.svg.png banner-772x250.png  && sips -c 250 772  banner-772x250.png
```

> `banner.svg` embeds `assets/images/cerebras.png` as a base64 data URI. If you
> swap the logo, re-embed it before re-rasterizing.

## Screenshots (optional)

Named `screenshot-1.png`, `screenshot-2.png`, … and described, in order, by a
`== Screenshots ==` section in `readme.txt`. This plugin is a headless provider
(no UI of its own), so screenshots are optional — capture the AI Client /
Connectors interface where the Cerebras provider appears, if you add any.
