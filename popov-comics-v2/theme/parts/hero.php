<?php /* The hero drawing. Args: class, depth. */ ?>
<svg class="<?php echo esc_attr($args['class'] ?? 'hero-fig'); ?>"<?php if (!empty($args['depth'])) : ?> data-depth="<?php echo esc_attr($args['depth']); ?>"<?php endif; ?> viewBox="0 0 400 520" role="img" aria-label="Cartoon superhero with a W on his chest">
        <g stroke="#120a2e" stroke-width="6" stroke-linejoin="round" stroke-linecap="round">
          <g class="cape">
            <path d="M128 205 Q20 330 52 512 L348 512 Q380 330 272 205 Z" fill="#ff3131"/>
            <path d="M92 512 Q110 400 150 330" fill="none" stroke-width="4"/>
            <path d="M308 512 Q290 400 250 330" fill="none" stroke-width="4"/>
          </g>
          <path d="M156 360 L150 470 L186 470 L198 380 L212 470 L250 470 L244 360 Z" fill="#3b2bd6"/>
          <path d="M140 470 L190 470 L190 508 L128 508 Q126 484 140 470 Z" fill="#ffd60a"/>
          <path d="M210 470 L260 470 Q274 484 272 508 L210 508 Z" fill="#ffd60a"/>
          <path d="M148 222 L84 292 L150 338" fill="none" stroke-width="46"/>
          <path d="M252 222 L316 292 L250 338" fill="none" stroke-width="46"/>
          <path d="M148 222 L84 292 L150 338" fill="none" stroke="#3b2bd6" stroke-width="34"/>
          <path d="M252 222 L316 292 L250 338" fill="none" stroke="#3b2bd6" stroke-width="34"/>
          <path d="M136 210 Q200 192 264 210 L250 366 L150 366 Z" fill="#6d3bff"/>
          <rect x="146" y="346" width="108" height="24" fill="#ffd60a"/>
          <rect x="186" y="342" width="28" height="32" rx="4" fill="#fff4d6"/>
          <circle cx="152" cy="340" r="19" fill="#f6c9a0"/>
          <circle cx="248" cy="340" r="19" fill="#f6c9a0"/>
          <circle cx="200" cy="272" r="38" fill="#ffd60a"/>
          <rect x="182" y="184" width="36" height="30" fill="#f6c9a0"/>
          <ellipse cx="141" cy="140" rx="11" ry="16" fill="#f6c9a0"/>
          <ellipse cx="259" cy="140" rx="11" ry="16" fill="#f6c9a0"/>
          <ellipse cx="200" cy="136" rx="60" ry="68" fill="#f6c9a0"/>
          <path d="M140 126 Q134 58 200 58 Q270 56 260 128 Q244 92 204 96 Q170 84 140 126 Z" fill="#3a2a20"/>
          <rect x="150" y="122" width="44" height="28" rx="10" fill="#120a2e"/>
          <rect x="206" y="122" width="44" height="28" rx="10" fill="#120a2e"/>
          <path d="M194 132 L206 132" fill="none"/>
          <g class="glint" stroke="#fff" stroke-width="4" fill="none">
            <path d="M158 130 L172 130"/><path d="M214 130 L228 130"/>
          </g>
          <path d="M172 170 Q202 194 232 166" fill="#fff"/>
          <path d="M172 170 Q200 176 232 166" fill="none" stroke-width="4"/>
        </g>
        <text x="200" y="291" text-anchor="middle" font-family="Bangers,'Arial Black',sans-serif" font-size="54" fill="#120a2e">W</text>
      </svg>
