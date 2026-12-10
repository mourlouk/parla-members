{{-- The look of parla.gr. Same file in parla-members and parla-communities.
     Older pages still use Tailwind classes: its colours are mapped onto the evening palette here. --}}
<link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
<link rel="stylesheet" href="https://fonts.bunny.net/css?family=alegreya:500,700|commissioner:400,500,600&display=swap">
<meta name="theme-color" content="#1d1338">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Commissioner', 'Segoe UI', 'system-ui', 'sans-serif'],
                    display: ['Alegreya', 'Georgia', 'serif'],
                },
                colors: {
                    // Evening violet
                    indigo: { 50: '#f5f0fd', 100: '#ebe2fb', 200: '#d8c8f5', 300: '#bba3ec', 400: '#9a7bdf', 500: '#7b58d3', 600: '#6341ca', 700: '#4d2fa8', 800: '#3a2470', 900: '#2a1c47' },
                    purple: { 50: '#faf0f8', 100: '#f3e0f0', 200: '#e6c1e0', 300: '#d29ac9', 400: '#b574ac', 500: '#9c5b9f', 600: '#8c4f9b', 700: '#6b3f8f', 800: '#4f2d6c', 900: '#3a2152' },
                    // The pages' green and blue accents join the violet family
                    blue: { 50: '#f5f0fd', 100: '#ebe2fb', 200: '#d8c8f5', 300: '#bba3ec', 400: '#9a7bdf', 500: '#7b58d3', 600: '#6341ca', 700: '#4d2fa8', 800: '#3a2470', 900: '#2a1c47' },
                    emerald: { 50: '#f5f0fd', 100: '#ebe2fb', 200: '#d8c8f5', 300: '#bba3ec', 400: '#9a7bdf', 500: '#7b58d3', 600: '#6341ca', 700: '#4d2fa8', 800: '#3a2470', 900: '#2a1c47' },
                    teal: { 50: '#eef6f8', 100: '#d9ecf0', 200: '#b5d8e0', 300: '#86bccb', 400: '#5a9cb0', 500: '#3f8399', 600: '#2f6f86', 700: '#255a6d', 800: '#1f4f61', 900: '#173b49' },
                    // Warm greys with a little violet in them
                    gray: { 50: '#faf6fc', 100: '#f3ecf8', 200: '#e3d6ee', 300: '#cbbbda', 400: '#a495b8', 500: '#7d6f93', 600: '#5f5277', 700: '#4a3d63', 800: '#362a50', 900: '#2a1c47' },
                    slate: { 50: '#faf6fc', 100: '#f3ecf8', 200: '#e3d6ee', 300: '#cbbbda', 400: '#a495b8', 500: '#7d6f93', 600: '#5f5277', 700: '#4a3d63', 800: '#362a50', 900: '#2a1c47' },
                    rose: { 50: '#fdf1f3', 100: '#fbe3e8', 200: '#f4c3cd', 300: '#eaa0b0', 400: '#e08a96', 500: '#d9748a', 600: '#b04a6e', 700: '#933a5b', 800: '#74304a', 900: '#5a263a' },
                },
            },
        },
    };
</script>
