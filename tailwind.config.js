module.exports = {
  content: [
    './*.php',
    './templates/**/*.php',
    './inc/**/*.php',
    './assets/js/**/*.js'
  ],
  theme: {
    extend: {
      colors: {
        emerald: {
          250: '#a7f3d0'
        },
        slate: {
          650: '#3f4b5f'
        },
        istiqrar: {
          body: '#f4f6f5',
          green: '#0F8A43',
          greenDark: '#0a6b33',
          greenLight: '#12a050',
          greenPale: '#e8f5ee',
          black: '#333333',
          navy: '#071b12',
          ink: '#122118',
          muted: '#617368',
          yellow: '#ffb703',
          page: '#f4f6f5'
        }
      },
      backgroundImage: {
        'istiqrar-gradient': 'linear-gradient(180deg, #ffffff 0%, #e8f5ee 40%, #d1ebe0 100%)',
      },
      fontFamily: {
        sans: ['Almarai', 'sans-serif'],
        almarai: ['Almarai', 'sans-serif']
      },
      spacing: {
        4.5: '1.125rem'
      },
      boxShadow: {
        soft: '0 18px 45px rgba(10, 107, 51, .10)',
        card: '0 14px 34px rgba(7, 27, 18, .08)',
        nav: '0 22px 60px rgba(7, 27, 18, .13)'
      },
      borderRadius: {
        nav: '0 0 34px 34px',
        '2.5xl': '1.25rem'
      },
      scale: {
        98: '.98',
        101: '1.01'
      },
      screens: {
        'max-900': { 'max': '900px' }
      },
      keyframes: {
        'float-slow': {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-6px)' }
        },
        'float-fast': {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(5px)' }
        }
      },
      animation: {
        'float-slow': 'float-slow 4.5s ease-in-out infinite',
        'float-fast': 'float-fast 3.5s ease-in-out infinite'
      }
    }
  },
  plugins: []
};
