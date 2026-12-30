Add-Type -AssemblyName System.Drawing
Add-Type -TypeDefinition @"
using System;
using System.Drawing;
using System.Drawing.Imaging;
using System.Runtime.InteropServices;

public static class LogoProcessor {
  public static void Process(string src, string outDir) {
    using (var bmp = new Bitmap(src)) {
      Console.WriteLine("Source: " + bmp.Width + "x" + bmp.Height + " " + bmp.PixelFormat);
      int w = bmp.Width, h = bmp.Height;
      var rect = new Rectangle(0, 0, w, h);
      using (var src32 = new Bitmap(w, h, PixelFormat.Format32bppArgb)) {
        using (var g0 = Graphics.FromImage(src32)) {
          g0.Clear(Color.Transparent);
          g0.DrawImage(bmp, 0, 0, w, h);
        }
        var bd = src32.LockBits(rect, ImageLockMode.ReadWrite, PixelFormat.Format32bppArgb);
        int bytes = Math.Abs(bd.Stride) * h;
        byte[] px = new byte[bytes];
        Marshal.Copy(bd.Scan0, px, 0, bytes);

        int minX = w, minY = h, maxX = 0, maxY = 0;
        for (int y = 0; y < h; y++) {
          int row = y * bd.Stride;
          for (int x = 0; x < w; x++) {
            int i = row + x * 4;
            byte b = px[i], g = px[i+1], r = px[i+2];
            double luma = 0.2126*r + 0.7152*g + 0.0722*b;
            if (luma < 28 && r < 40 && g < 40 && b < 40) {
              px[i] = px[i+1] = px[i+2] = px[i+3] = 0;
            } else {
              px[i+3] = 255;
              if (x < minX) minX = x;
              if (y < minY) minY = y;
              if (x > maxX) maxX = x;
              if (y > maxY) maxY = y;
            }
          }
        }
        Marshal.Copy(px, 0, bd.Scan0, bytes);
        src32.UnlockBits(bd);

        int pad = 8;
        minX = Math.Max(0, minX - pad);
        minY = Math.Max(0, minY - pad);
        maxX = Math.Min(w - 1, maxX + pad);
        maxY = Math.Min(h - 1, maxY + pad);
        int cw = maxX - minX + 1;
        int ch = maxY - minY + 1;
        Console.WriteLine("Crop: " + cw + "x" + ch);

        using (var cropped = new Bitmap(cw, ch, PixelFormat.Format32bppArgb)) {
          using (var g = Graphics.FromImage(cropped)) {
            g.Clear(Color.Transparent);
            g.DrawImage(src32, new Rectangle(0,0,cw,ch), minX, minY, cw, ch, GraphicsUnit.Pixel);
          }
          string logoPath = System.IO.Path.Combine(outDir, "logo.png");
          cropped.Save(logoPath, ImageFormat.Png);
          Console.WriteLine("Saved " + logoPath);

          using (var light = new Bitmap(cw, ch, PixelFormat.Format32bppArgb)) {
            var lrect = new Rectangle(0,0,cw,ch);
            var cbd = cropped.LockBits(lrect, ImageLockMode.ReadOnly, PixelFormat.Format32bppArgb);
            var lbd = light.LockBits(lrect, ImageLockMode.WriteOnly, PixelFormat.Format32bppArgb);
            int nbytes = Math.Abs(cbd.Stride) * ch;
            byte[] cp = new byte[nbytes];
            byte[] lp = new byte[nbytes];
            Marshal.Copy(cbd.Scan0, cp, 0, nbytes);
            for (int y = 0; y < ch; y++) {
              int row = y * cbd.Stride;
              int lrow = y * lbd.Stride;
              for (int x = 0; x < cw; x++) {
                int i = row + x * 4;
                int j = lrow + x * 4;
                byte bb = cp[i], gg = cp[i+1], rr = cp[i+2], aa = cp[i+3];
                if (aa < 10) {
                  lp[j]=lp[j+1]=lp[j+2]=lp[j+3]=0;
                  continue;
                }
                int sat = Math.Max(rr, Math.Max(gg, bb)) - Math.Min(rr, Math.Min(gg, bb));
                double luma = 0.2126*rr + 0.7152*gg + 0.0722*bb;
                if (sat < 35 && luma > 40 && luma < 200) {
                  lp[j]=lp[j+1]=lp[j+2]=245; lp[j+3]=aa;
                } else {
                  lp[j]=bb; lp[j+1]=gg; lp[j+2]=rr; lp[j+3]=aa;
                }
              }
            }
            Marshal.Copy(lp, 0, lbd.Scan0, nbytes);
            cropped.UnlockBits(cbd);
            light.UnlockBits(lbd);
            string lightPath = System.IO.Path.Combine(outDir, "logo-light.png");
            light.Save(lightPath, ImageFormat.Png);
            Console.WriteLine("Saved " + lightPath);
          }

          int iconH = (int)Math.Round(ch * 0.62);
          using (var fav = new Bitmap(128, 128, PixelFormat.Format32bppArgb)) {
            using (var gf = Graphics.FromImage(fav)) {
              gf.Clear(Color.Transparent);
              gf.InterpolationMode = System.Drawing.Drawing2D.InterpolationMode.HighQualityBicubic;
              gf.DrawImage(cropped, new Rectangle(8,8,112,112), 0, 0, cw, iconH, GraphicsUnit.Pixel);
            }
            string favPath = System.IO.Path.Combine(outDir, "favicon.png");
            fav.Save(favPath, ImageFormat.Png);
            Console.WriteLine("Saved " + favPath);
          }
        }
      }
    }
    Console.WriteLine("Done");
  }
}
"@

$src = "C:\Users\ADMIN\.cursor\projects\c-xampp-htdocs-rainish\assets\c__Users_ADMIN_AppData_Roaming_Cursor_User_workspaceStorage_04946edf3c1b71df93ef4057768b4500_images_fulllogo_transparent_nobuffer-1d65b17c-d217-4a13-b157-86676ff7a09a.png"
$outDir = "C:\xampp\htdocs\rainish\assets\images\icons"
[LogoProcessor]::Process($src, $outDir)
