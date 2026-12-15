import fs from 'node:fs';

// Extract the small set of Line Awesome solid glyphs used by the public site.
const root = 'node_modules/line-awesome/dist/line-awesome';
const css = fs.readFileSync(`${root}/css/line-awesome.css`, 'utf8');
const font = fs.readFileSync(`${root}/fonts/la-solid-900.svg`, 'utf8');
const names = ['calendar-check', 'building', 'shield-alt', 'tools', 'cogs', 'clock', 'award', 'phone',
    'calendar-alt', 'envelope', 'search', 'angle-left', 'angle-right', 'check', 'map-marker-alt', 'headset', 'star', 'circle'];
const glyphs = [...font.matchAll(/<glyph\b[\s\S]*?\/>/g)].map(match => match[0]);
const icons = {};
for (const name of names) {
    const code = css.match(new RegExp(`\\.la-${name}:before\\s*\\{\\s*content:\\s*"\\\\([a-f0-9]+)"`, 'i'))?.[1];
    const glyph = glyphs.find(item => item.toLowerCase().includes(`unicode="&#x${code};"`));
    const path = glyph?.match(/\bd="([^"]+)"/)?.[1];
    if (!path) throw new Error(`Missing glyph ${name} (${code})`);
    const width = Number(glyph.match(/horiz-adv-x="(\d+)"/)?.[1] ?? 1024);
    icons[name] = { width, path };
}
fs.writeFileSync('resources/site-icons.json', JSON.stringify(icons, null, 2) + '\n');
