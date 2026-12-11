module.exports = {
    content: [
        "resources/views/layouts/app.blade.php",
        "resources/views/public/**/*.blade.php",
        "resources/views/auth/**/*.blade.php",
        "resources/views/staff/scan.blade.php",
        "resources/views/components/**/*.blade.php",
        "public/js/*.js"
    ],
    ...{
        theme: {
            extend: {
                colors: {
                    obsidian: {
                        950: '#090E16',
                        900: '#0D141F',
                        850: '#111927',
                        800: '#162030',
                        700: '#1F2C40',
                    },
                    burgundy: {
                        950: '#090E16',
                        900: '#0D141F',
                        800: '#162030',
                        700: '#1F2C40',
                    },
                    emerald: {
                        950: '#090E16',
                        900: '#0D141F',
                        800: '#162030',
                    },
                    sage: {
                        200: '#F5F3EE',
                        400: '#9BA3B0',
                        500: '#727C8C',
                    },
                    gold: {
                        300: '#EBD383',
                        400: '#E2B96F',
                        500: '#D4AF37',
                        600: '#B89228',
                        700: '#8D662A',
                    },
                    ivory: {
                        50: '#F5F3EE',
                        100: '#EBE7DE',
                        200: '#D4CFC4',
                    },
                    espresso: '#162030',
                },
                fontFamily: {
                    serif: ['"Kugile"', '"Playfair Display"', '"Cormorant Garamond"', 'Georgia', 'serif'],
                    sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    mono: ['"JetBrains Mono"', 'monospace'],
                }
            }
        }
    },
};
