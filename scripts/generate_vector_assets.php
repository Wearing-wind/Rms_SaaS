<?php
// scripts/generate_vector_assets.php - Production Vector SVG Asset Generator for RMS SaaS

$baseDir = dirname(__DIR__);
$dishesDir = $baseDir . '/assets/images/dishes';
$brandingDir = $baseDir . '/assets/images/branding';

if (!is_dir($dishesDir)) @mkdir($dishesDir, 0755, true);
if (!is_dir($brandingDir)) @mkdir($brandingDir, 0755, true);

$svgs = [
    // 1. Royal Chicken Biryani
    'biryani.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgG" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#1e1814"/>
      <stop offset="100%" stop-color="#0c0a08"/>
    </radialGradient>
    <linearGradient id="bowlG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#d4af37"/>
      <stop offset="50%" stop-color="#aa7c11"/>
      <stop offset="100%" stop-color="#694d07"/>
    </linearGradient>
    <linearGradient id="riceG" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#ffd56b"/>
      <stop offset="40%" stop-color="#f5a623"/>
      <stop offset="100%" stop-color="#e28312"/>
    </linearGradient>
    <filter id="glow" x="-20%" y="-20%" width="140%" height="140%">
      <feGaussianBlur stdDeviation="8" result="blur"/>
      <feComposite in="SourceGraphic" in2="blur" operator="over"/>
    </filter>
  </defs>
  <rect width="800" height="600" fill="url(#bgG)"/>
  <!-- Ambient Shadow -->
  <ellipse cx="400" cy="460" rx="260" ry="40" fill="#000" opacity="0.6"/>
  <!-- Brass Pot Base -->
  <path d="M 180 340 C 180 470 620 470 620 340 Z" fill="url(#bowlG)"/>
  <ellipse cx="400" cy="340" rx="220" ry="50" fill="#7a5506"/>
  <!-- Fragrant Rice Mound -->
  <ellipse cx="400" cy="330" rx="200" ry="70" fill="url(#riceG)"/>
  <path d="M 220 330 Q 400 210 580 330 Q 400 370 220 330 Z" fill="#f7b731"/>
  <!-- Rice grains texture -->
  <g fill="#fff" opacity="0.4">
    <ellipse cx="320" cy="300" rx="12" ry="4" transform="rotate(25 320 300)"/>
    <ellipse cx="360" cy="280" rx="14" ry="4" transform="rotate(-15 360 280)"/>
    <ellipse cx="440" cy="275" rx="12" ry="4" transform="rotate(35 440 275)"/>
    <ellipse cx="480" cy="310" rx="14" ry="4" transform="rotate(-20 480 310)"/>
    <ellipse cx="400" cy="320" rx="13" ry="4" transform="rotate(5 400 320)"/>
    <ellipse cx="340" cy="340" rx="11" ry="4" transform="rotate(-40 340 340)"/>
    <ellipse cx="460" cy="345" rx="12" ry="4" transform="rotate(15 460 345)"/>
  </g>
  <!-- Tender Chicken Leg / Shank -->
  <g filter="url(#glow)">
    <path d="M 330 290 C 310 240 360 220 420 230 C 470 240 480 280 440 310 Z" fill="#b33927"/>
    <path d="M 430 230 L 510 180 C 525 170 540 185 530 200 L 460 260 Z" fill="#ecd0a8"/>
    <circle cx="525" cy="180" r="14" fill="#eed9c4"/>
  </g>
  <!-- Saffron & Herbs Garnish -->
  <g fill="#2ed573">
    <path d="M 380 250 C 360 230 380 210 400 230 C 420 210 440 230 420 250 Z"/>
    <path d="M 410 260 C 400 245 415 235 425 245 C 435 235 445 245 435 260 Z"/>
  </g>
  <!-- Fried Onion (Birista) accents -->
  <g stroke="#7b2d0e" stroke-width="3" stroke-linecap="round">
    <path d="M 300 320 Q 320 315 330 325"/>
    <path d="M 440 330 Q 460 335 470 325"/>
    <path d="M 370 345 Q 390 350 410 340"/>
  </g>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#d4af37" letter-spacing="3">ROYAL CHICKEN BIRYANI</text>
</svg>
SVG,

    // 2. Artisanal Cappuccino
    'cappuccino.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgC" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#1d1613"/>
      <stop offset="100%" stop-color="#0a0807"/>
    </radialGradient>
    <linearGradient id="saucerG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#3a3430"/>
      <stop offset="100%" stop-color="#181513"/>
    </linearGradient>
    <linearGradient id="cremaG" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#c88b56"/>
      <stop offset="100%" stop-color="#6f4323"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgC)"/>
  <!-- Ambient Shadow -->
  <ellipse cx="400" cy="460" rx="270" ry="35" fill="#000" opacity="0.5"/>
  <!-- Saucer -->
  <ellipse cx="400" cy="420" rx="240" ry="55" fill="url(#saucerG)" stroke="#4d4540" stroke-width="2"/>
  <ellipse cx="400" cy="415" rx="160" ry="35" fill="#181513"/>
  <!-- Cup Body -->
  <path d="M 260 270 C 260 410 540 410 540 270 Z" fill="#241e1b" stroke="#3d342f" stroke-width="3"/>
  <!-- Handle -->
  <path d="M 520 280 C 610 280 610 370 510 370" fill="none" stroke="#241e1b" stroke-width="26" stroke-linecap="round"/>
  <path d="M 520 280 C 610 280 610 370 510 370" fill="none" stroke="#3d342f" stroke-width="12" stroke-linecap="round"/>
  <!-- Cup Rim & Coffee Surface -->
  <ellipse cx="400" cy="270" rx="140" ry="50" fill="#241e1b"/>
  <ellipse cx="400" cy="270" rx="132" ry="44" fill="url(#cremaG)"/>
  <!-- Latte Art Microfoam Heart -->
  <path d="M 400 300 C 360 260 330 230 365 210 C 390 195 400 220 400 230 C 400 220 410 195 435 210 C 470 230 440 260 400 300 Z" fill="#fcf8f2" opacity="0.95"/>
  <!-- Swirl Crema ring -->
  <path d="M 330 250 Q 400 285 470 250" fill="none" stroke="#a3663b" stroke-width="3" opacity="0.6"/>
  <!-- Steam Curves -->
  <g stroke="#ffffff" stroke-width="2" stroke-linecap="round" opacity="0.25">
    <path d="M 370 180 Q 350 140 370 100"/>
    <path d="M 400 170 Q 420 130 400 90"/>
    <path d="M 430 180 Q 410 140 430 100"/>
  </g>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#e2ba8e" letter-spacing="3">ARTISANAL CAPPUCCINO</text>
</svg>
SVG,

    // 3. Himalayan Steamed Momo
    'momo.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgM" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#161b17"/>
      <stop offset="100%" stop-color="#0a0c0a"/>
    </radialGradient>
    <linearGradient id="steamerG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#d6a86c"/>
      <stop offset="50%" stop-color="#b08248"/>
      <stop offset="100%" stop-color="#735227"/>
    </linearGradient>
    <linearGradient id="momoG" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#ffffff"/>
      <stop offset="60%" stop-color="#f5ede0"/>
      <stop offset="100%" stop-color="#ded0be"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgM)"/>
  <!-- Steamer Basket Base -->
  <ellipse cx="400" cy="450" rx="270" ry="40" fill="#000" opacity="0.6"/>
  <path d="M 170 330 C 170 450 630 450 630 330 Z" fill="url(#steamerG)"/>
  <ellipse cx="400" cy="330" rx="230" ry="50" fill="#8f6330"/>
  <ellipse cx="400" cy="330" rx="215" ry="45" fill="#4d3519"/>
  <!-- Central Chutney Bowl -->
  <circle cx="400" cy="330" r="42" fill="#d63031"/>
  <ellipse cx="400" cy="330" rx="38" ry="25" fill="#e17055"/>
  <circle cx="400" cy="328" r="8" fill="#ffeaa7" opacity="0.6"/>
  <!-- Momo 1 (Top Left) -->
  <g transform="translate(260, 270)">
    <ellipse cx="40" cy="35" rx="36" ry="28" fill="url(#momoG)"/>
    <path d="M 20 28 Q 40 10 60 28" fill="none" stroke="#b89d7b" stroke-width="2.5"/>
    <circle cx="40" cy="18" r="4" fill="#a08564"/>
  </g>
  <!-- Momo 2 (Top Right) -->
  <g transform="translate(460, 270)">
    <ellipse cx="40" cy="35" rx="36" ry="28" fill="url(#momoG)"/>
    <path d="M 20 28 Q 40 10 60 28" fill="none" stroke="#b89d7b" stroke-width="2.5"/>
    <circle cx="40" cy="18" r="4" fill="#a08564"/>
  </g>
  <!-- Momo 3 (Bottom Left) -->
  <g transform="translate(270, 340)">
    <ellipse cx="40" cy="35" rx="36" ry="28" fill="url(#momoG)"/>
    <path d="M 20 28 Q 40 10 60 28" fill="none" stroke="#b89d7b" stroke-width="2.5"/>
    <circle cx="40" cy="18" r="4" fill="#a08564"/>
  </g>
  <!-- Momo 4 (Bottom Right) -->
  <g transform="translate(450, 340)">
    <ellipse cx="40" cy="35" rx="36" ry="28" fill="url(#momoG)"/>
    <path d="M 20 28 Q 40 10 60 28" fill="none" stroke="#b89d7b" stroke-width="2.5"/>
    <circle cx="40" cy="18" r="4" fill="#a08564"/>
  </g>
  <!-- Momo 5 (Front Center) -->
  <g transform="translate(360, 380)">
    <ellipse cx="40" cy="35" rx="38" ry="30" fill="url(#momoG)"/>
    <path d="M 18 28 Q 40 8 62 28" fill="none" stroke="#b89d7b" stroke-width="2.5"/>
    <circle cx="40" cy="16" r="4" fill="#a08564"/>
  </g>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#eccc68" letter-spacing="3">HIMALAYAN STEAMED MOMO</text>
</svg>
SVG,

    // 4. Margherita Woodfired Pizza
    'pizza.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgP" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#1c1613"/>
      <stop offset="100%" stop-color="#0a0807"/>
    </radialGradient>
    <radialGradient id="crustG" cx="50%" cy="50%" r="50%">
      <stop offset="78%" stop-color="#d9822b"/>
      <stop offset="92%" stop-color="#aa5b16"/>
      <stop offset="100%" stop-color="#733908"/>
    </radialGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgP)"/>
  <ellipse cx="400" cy="460" rx="260" ry="35" fill="#000" opacity="0.6"/>
  <!-- Pizza Board -->
  <circle cx="400" cy="310" r="215" fill="#3a2e26" stroke="#4f3f35" stroke-width="6"/>
  <!-- Pizza Crust -->
  <circle cx="400" cy="310" r="195" fill="url(#crustG)"/>
  <!-- Tomato Sauce -->
  <circle cx="400" cy="310" r="172" fill="#c0392b"/>
  <!-- Melted Mozzarella Swirls -->
  <circle cx="400" cy="310" r="162" fill="#f8c291" opacity="0.85"/>
  <circle cx="360" cy="270" r="28" fill="#fff" opacity="0.9"/>
  <circle cx="440" cy="280" r="32" fill="#fff" opacity="0.9"/>
  <circle cx="370" cy="350" r="30" fill="#fff" opacity="0.9"/>
  <circle cx="435" cy="345" r="26" fill="#fff" opacity="0.9"/>
  <circle cx="400" cy="310" r="22" fill="#fff" opacity="0.9"/>
  <!-- Basil Leaves -->
  <g fill="#27ae60">
    <path d="M 390 250 C 370 230 390 215 410 230 C 420 245 405 260 390 250 Z"/>
    <path d="M 440 310 C 465 295 480 315 465 330 C 445 335 435 320 440 310 Z"/>
    <path d="M 350 315 C 330 300 320 320 335 335 C 350 345 360 325 350 315 Z"/>
    <path d="M 390 370 C 410 390 425 375 415 360 C 400 350 385 360 390 370 Z"/>
  </g>
  <!-- Cherry Tomato Slices -->
  <g fill="#e74c3c" stroke="#c0392b" stroke-width="2">
    <circle cx="330" cy="280" r="14"/>
    <circle cx="465" cy="265" r="14"/>
    <circle cx="440" cy="380" r="14"/>
    <circle cx="340" cy="365" r="14"/>
  </g>
  <text x="400" y="560" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#f39c12" letter-spacing="3">WOODFIRED MARGHERITA</text>
</svg>
SVG,

    // 5. Classic Butter Chicken
    'butter-chicken.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgBC" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#1f1511"/>
      <stop offset="100%" stop-color="#0a0705"/>
    </radialGradient>
    <linearGradient id="handiG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#c96d39"/>
      <stop offset="50%" stop-color="#93491f"/>
      <stop offset="100%" stop-color="#55240a"/>
    </linearGradient>
    <radialGradient id="gravyG" cx="45%" cy="45%" r="60%">
      <stop offset="0%" stop-color="#e65100"/>
      <stop offset="60%" stop-color="#d84315"/>
      <stop offset="100%" stop-color="#bf360c"/>
    </radialGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgBC)"/>
  <ellipse cx="400" cy="460" rx="260" ry="35" fill="#000" opacity="0.6"/>
  <!-- Copper Handi Bowl -->
  <path d="M 210 320 C 210 460 590 460 590 320 Z" fill="url(#handiG)"/>
  <ellipse cx="400" cy="320" rx="190" ry="46" fill="#6a3112"/>
  <ellipse cx="400" cy="320" rx="178" ry="40" fill="url(#gravyG)"/>
  <!-- Chicken Chunks in Gravy -->
  <ellipse cx="340" cy="320" rx="26" ry="16" fill="#a73a11"/>
  <ellipse cx="450" cy="325" rx="30" ry="18" fill="#a73a11"/>
  <ellipse cx="400" cy="340" rx="34" ry="18" fill="#a73a11"/>
  <!-- Cream Swirl -->
  <path d="M 330 310 C 370 290 450 300 460 330 C 470 355 410 360 370 340" fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round" opacity="0.9"/>
  <!-- Coriander Sprigs -->
  <g fill="#27ae60">
    <circle cx="395" cy="315" r="6"/>
    <circle cx="410" cy="312" r="5"/>
    <circle cx="405" cy="325" r="5"/>
  </g>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#ff7043" letter-spacing="3">CLASSIC BUTTER CHICKEN</text>
</svg>
SVG,

    // 6. Chilled Mango Lassi
    'mango-lassi.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgL" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#181a14"/>
      <stop offset="100%" stop-color="#090a07"/>
    </radialGradient>
    <linearGradient id="lassiG" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#ffeaa7"/>
      <stop offset="30%" stop-color="#fdcb6e"/>
      <stop offset="100%" stop-color="#e17055"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgL)"/>
  <ellipse cx="400" cy="490" rx="160" ry="25" fill="#000" opacity="0.5"/>
  <!-- Tall Frosted Glass Body -->
  <path d="M 330 180 L 350 460 C 350 480 450 480 450 460 L 470 180 Z" fill="url(#lassiG)" opacity="0.95"/>
  <!-- Glass Rim -->
  <ellipse cx="400" cy="180" rx="70" ry="18" fill="#ffeaa7"/>
  <!-- Straw -->
  <path d="M 410 180 L 440 90" stroke="#ff7675" stroke-width="12" stroke-linecap="round"/>
  <!-- Mint Leaf on Rim -->
  <g fill="#00b894" transform="translate(340, 160)">
    <path d="M 10 10 C 25 -5 40 5 35 25 C 20 25 15 20 10 10 Z"/>
  </g>
  <!-- Pistachio Dust Sprinkles -->
  <g fill="#2ed573">
    <circle cx="390" cy="180" r="2"/>
    <circle cx="410" cy="185" r="2.5"/>
    <circle cx="420" cy="178" r="2"/>
    <circle cx="380" cy="183" r="1.5"/>
  </g>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#f9ca24" letter-spacing="3">CHILLED MANGO LASSI</text>
</svg>
SVG,

    // 7. Chocolate Lava Cake
    'lava-cake.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgLC" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#191316"/>
      <stop offset="100%" stop-color="#0a0709"/>
    </radialGradient>
    <linearGradient id="cakeG" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#4a2818"/>
      <stop offset="100%" stop-color="#24120a"/>
    </linearGradient>
    <linearGradient id="lavaG" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#5a1d0f"/>
      <stop offset="100%" stop-color="#2c0c05"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgLC)"/>
  <!-- White Designer Plate -->
  <ellipse cx="400" cy="420" rx="280" ry="55" fill="#f5f6fa" stroke="#dcdde1" stroke-width="2"/>
  <ellipse cx="400" cy="415" rx="210" ry="38" fill="#ffffff"/>
  <!-- Cake Mound -->
  <path d="M 280 400 C 290 280 510 280 520 400 Z" fill="url(#cakeG)"/>
  <ellipse cx="400" cy="300" rx="80" ry="20" fill="#361a0d"/>
  <!-- Molten Chocolate Lava Ooze -->
  <path d="M 360 380 C 370 425 430 425 440 380 Q 420 415 390 418 Q 370 415 360 380 Z" fill="url(#lavaG)"/>
  <ellipse cx="400" cy="418" rx="35" ry="10" fill="#2c0c05"/>
  <!-- Madagascar Vanilla Gelato Scoop -->
  <circle cx="480" cy="360" r="32" fill="#fff9e6"/>
  <!-- Strawberry Garnish -->
  <path d="M 330 390 C 320 375 340 360 350 375 C 360 390 340 405 330 390 Z" fill="#eb2f06"/>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#e1b12c" letter-spacing="3">CHOCOLATE LAVA CAKE</text>
</svg>
SVG,

    // 8. Herb Grilled Salmon
    'salmon.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgS" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#14191c"/>
      <stop offset="100%" stop-color="#06090a"/>
    </radialGradient>
    <linearGradient id="salmonG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#ff7675"/>
      <stop offset="50%" stop-color="#e17055"/>
      <stop offset="100%" stop-color="#d63031"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgS)"/>
  <!-- Slate Serving Platter -->
  <rect x="150" y="200" width="500" height="260" rx="30" fill="#2d3436" stroke="#485460" stroke-width="4"/>
  <!-- Asparagus Spears -->
  <g stroke="#00b894" stroke-width="10" stroke-linecap="round">
    <line x1="220" y1="280" x2="380" y2="400"/>
    <line x1="240" y1="260" x2="400" y2="380"/>
    <line x1="260" y1="240" x2="420" y2="360"/>
  </g>
  <!-- Salmon Fillet -->
  <path d="M 330 260 L 530 290 L 490 390 L 290 360 Z" fill="url(#salmonG)"/>
  <!-- Grill Marks -->
  <g stroke="#631b0e" stroke-width="5" stroke-linecap="round">
    <line x1="360" y1="270" x2="320" y2="350"/>
    <line x1="410" y1="275" x2="370" y2="355"/>
    <line x1="460" y1="280" x2="420" y2="360"/>
  </g>
  <!-- Lemon Wedge -->
  <path d="M 500 370 A 35 35 0 0 1 540 330 Z" fill="#ffeaa7" stroke="#fdcb6e" stroke-width="4"/>
  <text x="400" y="540" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#74b9ff" letter-spacing="3">HERB GRILLED SALMON</text>
</svg>
SVG,

    // 9. Cold Brew Iced Coffee
    'cold-brew.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgCB" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#161412"/>
      <stop offset="100%" stop-color="#080706"/>
    </radialGradient>
    <linearGradient id="brewG" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#fff8ed"/>
      <stop offset="35%" stop-color="#804a26"/>
      <stop offset="100%" stop-color="#2b1509"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgCB)"/>
  <ellipse cx="400" cy="490" rx="150" ry="25" fill="#000" opacity="0.5"/>
  <!-- Tumbler Glass -->
  <path d="M 320 160 L 345 460 C 345 475 455 475 455 460 L 480 160 Z" fill="url(#brewG)" opacity="0.95"/>
  <!-- Floating Ice Cubes -->
  <g fill="#ffffff" opacity="0.35" stroke="#ffffff" stroke-width="2">
    <rect x="360" y="220" width="45" height="45" rx="8" transform="rotate(15 360 220)"/>
    <rect x="400" y="290" width="40" height="40" rx="8" transform="rotate(-20 400 290)"/>
    <rect x="365" y="360" width="45" height="45" rx="8" transform="rotate(8 365 360)"/>
  </g>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#d2a679" letter-spacing="3">COLD BREW ICED COFFEE</text>
</svg>
SVG,

    // 10. Crispy Spring Rolls
    'spring-rolls.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgSR" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#181816"/>
      <stop offset="100%" stop-color="#090908"/>
    </radialGradient>
    <linearGradient id="rollG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#f5cd79"/>
      <stop offset="50%" stop-color="#e19736"/>
      <stop offset="100%" stop-color="#a65e07"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgSR)"/>
  <!-- Rectangular Dark Slate Platter -->
  <rect x="180" y="200" width="440" height="260" rx="25" fill="#2d3436" stroke="#485460" stroke-width="3"/>
  <!-- Spring Roll 1 -->
  <rect x="250" y="240" width="220" height="42" rx="15" transform="rotate(-25 250 240)" fill="url(#rollG)"/>
  <!-- Spring Roll 2 -->
  <rect x="260" y="320" width="220" height="42" rx="15" transform="rotate(-25 260 320)" fill="url(#rollG)"/>
  <!-- Spring Roll 3 -->
  <rect x="270" y="400" width="220" height="42" rx="15" transform="rotate(-25 270 400)" fill="url(#rollG)"/>
  <!-- Sweet Chili Dip Small Bowl -->
  <circle cx="510" cy="330" r="35" fill="#c0392b" stroke="#7f1d1d" stroke-width="4"/>
  <circle cx="510" cy="330" r="28" fill="#e74c3c"/>
  <circle cx="506" cy="326" r="3" fill="#f1c40f"/>
  <circle cx="516" cy="334" r="2.5" fill="#f1c40f"/>
  <text x="400" y="550" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="28" fill="#f5cd79" letter-spacing="3">CRISPY SPRING ROLLS</text>
</svg>
SVG,

    // 11. Default Chef Specialty Dish
    'default-dish.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <radialGradient id="bgDD" cx="50%" cy="50%" r="75%">
      <stop offset="0%" stop-color="#1e1e24"/>
      <stop offset="100%" stop-color="#0c0d10"/>
    </radialGradient>
    <linearGradient id="goldPlate" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#d4af37"/>
      <stop offset="50%" stop-color="#aa7c11"/>
      <stop offset="100%" stop-color="#694d07"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bgDD)"/>
  <circle cx="400" cy="300" r="180" fill="#18191f" stroke="url(#goldPlate)" stroke-width="4"/>
  <circle cx="400" cy="300" r="140" fill="#121318"/>
  <!-- Cloche Cover / Gourmet Serving Motif -->
  <path d="M 290 320 C 290 220 510 220 510 320 Z" fill="none" stroke="url(#goldPlate)" stroke-width="8"/>
  <line x1="270" y1="330" x2="530" y2="330" stroke="url(#goldPlate)" stroke-width="8" stroke-linecap="round"/>
  <circle cx="400" cy="205" r="14" fill="#d4af37"/>
  <!-- Elegant Sparkles -->
  <polygon points="400,140 405,155 420,160 405,165 400,180 395,165 380,160 395,155" fill="#f5cd79"/>
  <text x="400" y="440" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="24" fill="#d4af37" letter-spacing="4">CHEF'S SIGNATURE CREATION</text>
</svg>
SVG
];

foreach ($svgs as $filename => $svgContent) {
    file_put_contents($dishesDir . '/' . $filename, trim($svgContent));
    // Also copy to images/assets/images/dishes/ and images/dishes/ for fallback paths
    @file_put_contents($baseDir . '/images/assets/images/dishes/' . $filename, trim($svgContent));
    @file_put_contents($baseDir . '/images/dishes/' . $filename, trim($svgContent));
    echo "  ✅ Created dish asset: {$filename}\n";
}

// 12. Restaurant Branding Logo
$brandLogoSvg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="100%" height="100%">
  <defs>
    <linearGradient id="goldG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#f9ca24"/>
      <stop offset="50%" stop-color="#f0932b"/>
      <stop offset="100%" stop-color="#eb4d4b"/>
    </linearGradient>
  </defs>
  <rect width="500" height="500" rx="100" fill="#0f1115"/>
  <circle cx="250" cy="250" r="190" fill="none" stroke="url(#goldG)" stroke-width="8"/>
  <!-- Mountain Peaks & Crown Motif -->
  <path d="M 140 310 L 220 200 L 280 270 L 340 180 L 400 310 Z" fill="url(#goldG)"/>
  <!-- Monogram Cutout -->
  <text x="250" y="380" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="44" fill="#ffffff" letter-spacing="6">HIMALAYAN</text>
  <text x="250" y="420" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="700" font-size="20" fill="#f9ca24" letter-spacing="8">GOURMET &amp; CAFE</text>
</svg>
SVG;
file_put_contents($brandingDir . '/restaurant-logo.svg', trim($brandLogoSvg));
@file_put_contents($baseDir . '/images/assets/images/branding/restaurant-logo.svg', trim($brandLogoSvg));
echo "  ✅ Created branding asset: restaurant-logo.svg\n";

// 13. Merchant QR Payment Graphic
$qrPaymentSvg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 700" width="100%" height="100%">
  <defs>
    <linearGradient id="qrCardG" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#1e222d"/>
      <stop offset="100%" stop-color="#0f1117"/>
    </linearGradient>
  </defs>
  <rect width="600" height="700" rx="40" fill="url(#qrCardG)" stroke="#2f3640" stroke-width="4"/>
  <!-- Header -->
  <rect x="0" y="0" width="600" height="120" rx="40" fill="#2c3e50"/>
  <text x="300" y="60" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="900" font-size="26" fill="#ffffff" letter-spacing="2">HIMALAYAN GOURMET &amp; CAFE</text>
  <text x="300" y="95" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-weight="700" font-size="16" fill="#f1c40f" letter-spacing="4">SCAN &amp; PAY INSTANTLY</text>
  <!-- QR Code White Box -->
  <rect x="120" y="160" width="360" height="360" rx="20" fill="#ffffff"/>
  <!-- QR Corner Finders -->
  <rect x="150" y="190" width="80" height="80" rx="12" fill="#0f1117"/>
  <rect x="165" y="205" width="50" height="50" rx="6" fill="#ffffff"/>
  <rect x="175" y="215" width="30" height="30" rx="4" fill="#0f1117"/>

  <rect x="370" y="190" width="80" height="80" rx="12" fill="#0f1117"/>
  <rect x="385" y="205" width="50" height="50" rx="6" fill="#ffffff"/>
  <rect x="395" y="215" width="30" height="30" rx="4" fill="#0f1117"/>

  <rect x="150" y="410" width="80" height="80" rx="12" fill="#0f1117"/>
  <rect x="165" y="425" width="50" height="50" rx="6" fill="#ffffff"/>
  <rect x="175" y="435" width="30" height="30" rx="4" fill="#0f1117"/>

  <!-- Center Monogram -->
  <rect x="260" y="300" width="80" height="80" rx="16" fill="#f39c12"/>
  <text x="300" y="352" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, sans-serif" font-weight="900" font-size="34" fill="#ffffff">RMS</text>

  <!-- Dummy Data Pattern Modules -->
  <g fill="#0f1117">
    <rect x="250" y="200" width="20" height="20" rx="4"/>
    <rect x="290" y="220" width="20" height="20" rx="4"/>
    <rect x="330" y="200" width="20" height="20" rx="4"/>
    <rect x="170" y="310" width="20" height="20" rx="4"/>
    <rect x="210" y="330" width="20" height="20" rx="4"/>
    <rect x="370" y="310" width="20" height="20" rx="4"/>
    <rect x="410" y="330" width="20" height="20" rx="4"/>
    <rect x="270" y="410" width="20" height="20" rx="4"/>
    <rect x="310" y="430" width="20" height="20" rx="4"/>
    <rect x="370" y="430" width="20" height="20" rx="4"/>
    <rect x="410" y="410" width="20" height="20" rx="4"/>
  </g>

  <!-- Supported Gateways Badge Bar -->
  <text x="300" y="580" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, sans-serif" font-weight="800" font-size="18" fill="#ecf0f1">Accepted Payment Networks</text>
  <g transform="translate(140, 610)">
    <rect x="0" y="0" width="90" height="34" rx="8" fill="#60a5fa"/>
    <text x="45" y="23" text-anchor="middle" font-family="sans-serif" font-weight="900" font-size="14" fill="#ffffff">Fonepay</text>

    <rect x="110" y="0" width="90" height="34" rx="8" fill="#4ade80"/>
    <text x="155" y="23" text-anchor="middle" font-family="sans-serif" font-weight="900" font-size="14" fill="#ffffff">eSewa</text>

    <rect x="220" y="0" width="90" height="34" rx="8" fill="#a855f7"/>
    <text x="265" y="23" text-anchor="middle" font-family="sans-serif" font-weight="900" font-size="14" fill="#ffffff">Khalti</text>
  </g>
</svg>
SVG;
file_put_contents($brandingDir . '/qr-payment.svg', trim($qrPaymentSvg));
@file_put_contents($baseDir . '/images/assets/images/branding/qr-payment.svg', trim($qrPaymentSvg));
@file_put_contents($baseDir . '/images/payment/sample_qr.svg', trim($qrPaymentSvg));
echo "  ✅ Created branding asset: qr-payment.svg\n";

echo "All vector assets generated successfully.\n";
