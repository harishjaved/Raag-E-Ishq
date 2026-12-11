module.exports = {
    content: [
        "joygivers-website/index.html",
        "joygivers-website/gallery.html",
        "resources/views/public/joygivers-project-details.blade.php",
        "public/js/joygivers-*.js"
    ],
    theme: {
      extend: {
        colors: {
          leaf: {
            50: '#F4FAF0',
            100: '#E8F5DF',
            200: '#CFEBB9',
            300: '#A5DC7C',
            400: '#60E800',
            500: '#49BE00',
            600: '#2E8B00',
            700: '#1D6B0C',
            800: '#144D18',
            900: '#0F3219',
            950: '#0A2110',
          },
          forest: {
            900: '#0E2816',
            700: '#2E4935',
            600: '#4A6350',
          }
        },
        fontFamily: {
          serif: ['"Kugile"', '"Playfair Display"', '"Cormorant Garamond"', 'Georgia', 'serif'],
          sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
          mono: ['"JetBrains Mono"', 'monospace'],
        }
      }
    },
};
