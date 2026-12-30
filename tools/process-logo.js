const fs = require('fs');
const path = require('path');
const jpeg = require('jpeg-js');
const { PNG } = require('pngjs');

const src = 'C:/Users/ADMIN/.cursor/projects/c-xampp-htdocs-rainish/assets/c__Users_ADMIN_AppData_Roaming_Cursor_User_workspaceStorage_04946edf3c1b71df93ef4057768b4500_images_fulllogo_transparent_nobuffer-1d65b17c-d217-4a13-b157-86676ff7a09a.png';
const outDir = 'C:/xampp/htdocs/rainish/assets/images/icons';

const decoded = jpeg.decode(fs.readFileSync(src), { useTArray: true });
const { width, height, data } = decoded;
console.log(`Source JPEG: ${width}x${height}`);

let minX = width, minY = height, maxX = 0, maxY = 0;
const rgba = Buffer.alloc(width * height * 4);

for (let i = 0; i < width * height; i++) {
  const o = i * 4;
  const r = data[o], g = data[o + 1], b = data[o + 2];
  const luma = 0.2126 * r + 0.7152 * g + 0.0722 * b;
  if (luma < 28 && r < 40 && g < 40 && b < 40) {
    rgba[o] = rgba[o + 1] = rgba[o + 2] = rgba[o + 3] = 0;
    continue;
  }
  rgba[o] = r;
  rgba[o + 1] = g;
  rgba[o + 2] = b;
  rgba[o + 3] = 255;
  const x = i % width;
  const y = (i / width) | 0;
  if (x < minX) minX = x;
  if (y < minY) minY = y;
  if (x > maxX) maxX = x;
  if (y > maxY) maxY = y;
}

const pad = 8;
minX = Math.max(0, minX - pad);
minY = Math.max(0, minY - pad);
maxX = Math.min(width - 1, maxX + pad);
maxY = Math.min(height - 1, maxY + pad);
const cw = maxX - minX + 1;
const ch = maxY - minY + 1;
console.log(`Crop: ${cw}x${ch}`);

function makePng(w, h, buf) {
  const png = new PNG({ width: w, height: h });
  buf.copy(png.data);
  return PNG.sync.write(png);
}

const cropped = Buffer.alloc(cw * ch * 4);
for (let y = 0; y < ch; y++) {
  for (let x = 0; x < cw; x++) {
    const si = ((minY + y) * width + (minX + x)) * 4;
    const di = (y * cw + x) * 4;
    cropped[di] = rgba[si];
    cropped[di + 1] = rgba[si + 1];
    cropped[di + 2] = rgba[si + 2];
    cropped[di + 3] = rgba[si + 3];
  }
}

fs.writeFileSync(path.join(outDir, 'logo.png'), makePng(cw, ch, cropped));
console.log('Saved logo.png');

const light = Buffer.from(cropped);
for (let i = 0; i < cw * ch; i++) {
  const o = i * 4;
  const r = light[o], g = light[o + 1], b = light[o + 2], a = light[o + 3];
  if (a < 10) continue;
  const sat = Math.max(r, g, b) - Math.min(r, g, b);
  const luma = 0.2126 * r + 0.7152 * g + 0.0722 * b;
  if (sat < 35 && luma > 40 && luma < 200) {
    light[o] = light[o + 1] = light[o + 2] = 245;
  }
}
fs.writeFileSync(path.join(outDir, 'logo-light.png'), makePng(cw, ch, light));
console.log('Saved logo-light.png');

const iconH = Math.round(ch * 0.62);
const favSize = 128;
const fav = Buffer.alloc(favSize * favSize * 4);
const inset = 8;
const box = favSize - inset * 2;
for (let y = 0; y < box; y++) {
  for (let x = 0; x < box; x++) {
    const sx = Math.min(cw - 1, Math.floor((x / box) * cw));
    const sy = Math.min(iconH - 1, Math.floor((y / box) * iconH));
    const si = (sy * cw + sx) * 4;
    const di = ((y + inset) * favSize + (x + inset)) * 4;
    fav[di] = cropped[si];
    fav[di + 1] = cropped[si + 1];
    fav[di + 2] = cropped[si + 2];
    fav[di + 3] = cropped[si + 3];
  }
}
fs.writeFileSync(path.join(outDir, 'favicon.png'), makePng(favSize, favSize, fav));
console.log('Saved favicon.png');
console.log('Done');
