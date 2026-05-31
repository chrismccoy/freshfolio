module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './template-pages/**/*.php',
    './inc/**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        surface: {
          DEFAULT: '#f5f5f7',
          card: '#ffffff',
        },
        ink: '#1d1d1f',
        muted: '#595961',
        accent: {
          DEFAULT: '#0071e3',
          dk: '#0058c5',
        },
        success: '#34c759',
        danger: '#ff375f',
        purple: '#af52de',
      },
      borderColor: {
        subtle: 'rgba(0, 0, 0, 0.07)',
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
        mono: ['ui-monospace', '"SF Mono"', 'Menlo', 'monospace'],
      },
      maxWidth: {
        container: '1120px',
        narrow: '880px',
      },
      borderRadius: {
        card: '20px',
        'card-lg': '24px',
      },
      boxShadow: {
        'bento-sm': '0 2px 8px rgba(0, 0, 0, 0.06), 0 8px 24px rgba(0, 0, 0, 0.04)',
        'bento-md': '0 4px 16px rgba(0, 0, 0, 0.08), 0 16px 40px rgba(0, 0, 0, 0.07)',
        'btn-blue': '0 4px 14px rgba(0, 113, 227, 0.35)',
        'btn-blue-h': '0 6px 18px rgba(0, 113, 227, 0.45)',
        'btn-white': '0 4px 14px rgba(0, 0, 0, 0.15)',
        'btn-dark': '0 4px 14px rgba(0, 0, 0, 0.25)',
      },
      keyframes: {
        'pulse-avail': {
          '0%, 100%': { boxShadow: '0 0 0 4px rgba(52, 199, 89, 0.18)' },
          '50%': { boxShadow: '0 0 0 8px rgba(52, 199, 89, 0.05)' },
        },
        'palette-in': {
          '0%': { opacity: '0', transform: 'translateY(-8px) scale(0.98)' },
          '100%': { opacity: '1', transform: 'translateY(0) scale(1)' },
        },
        'panel-down': {
          '0%': { opacity: '0', transform: 'translateY(-8px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
      animation: {
        'pulse-avail': 'pulse-avail 2s ease-in-out infinite',
        'palette-in': 'palette-in 200ms ease-out both',
        'panel-down': 'panel-down 200ms ease-out both',
      },
      zIndex: {
        header: '50',
        palette: '100',
      },
    },
  },
  plugins: [],
};
