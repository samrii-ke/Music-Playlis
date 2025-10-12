/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './index.html',
    './src/**/*.{vue,js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      colors: {
        accent: {
          DEFAULT: '#28b0a6',
          50: '#ecfbf9',
          100: '#c9f3ee',
          200: '#93e7dd',
          300: '#5ad6c9',
          400: '#33c7b7',
          500: '#28b0a6',
          600: '#1f908a',
          700: '#1e6f6c',
          800: '#1c5857',
          900: '#1a4949',
        },
      },
      boxShadow: {
        glass: '0 10px 30px rgba(0,0,0,0.08)',
        soft: '0 4px 16px rgba(0,0,0,0.06)'
      },
      backdropBlur: {
        xs: '2px',
      },
      borderRadius: {
        card: '18px',
      }
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
}
