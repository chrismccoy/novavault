module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './inc/**/*.php',
    './assets/js/**/*.js',
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        vault: {
          bg: '#08080c',
          card: '#131316',
          toast: '#141417',
        },
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
        display: ['"Plus Jakarta Sans"', 'Inter', 'system-ui'],
      },
      maxWidth: {
        content: '1280px',
      },
      borderRadius: {
        card: '1.6rem',
      },
      animation: {
        float: 'float 9s ease-in-out infinite',
        'float-2': 'float 12s ease-in-out infinite reverse',
        shine: 'shine 2.8s linear infinite',
        pop: 'pop .5s cubic-bezier(.22,1,.36,1)',
        'pop-in': 'pop .6s ease',
      },
      keyframes: {
        float: {
          '0%,100%': { transform: 'translateY(0) scale(1)' },
          '50%': { transform: 'translateY(-30px) scale(1.05)' },
        },
        shine: {
          '0%': { transform: 'translateX(-150%) skewX(-15deg)' },
          '100%': { transform: 'translateX(250%) skewX(-15deg)' },
        },
        pop: {
          '0%': { transform: 'scale(.96) translateY(8px)', opacity: '0' },
          '100%': { transform: 'scale(1) translateY(0)', opacity: '1' },
        },
      },
    },
  },
  plugins: [],
};
