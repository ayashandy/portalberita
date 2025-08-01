<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Crete+Round:ital,wght@1,400&display=swap" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Besley:wght@400;500;600;700&display=swap" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@200;400;500&display=swap" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bebas+Neue:wght@400&display=swap" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Arizonia:wght@400&display=swap" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:ital,wght@1,500&display=swap" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400&display=swap" />
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Besley&family=Crete+Round&display=swap" rel="stylesheet">

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    besley: ['Besley', 'serif'],
                    crete: ['Crete Round', 'serif'],
                    bricolage: ['Bricolage Grotesque', 'sans-serif'],
                    bebas: ['Bebas Neue', 'sans-serif'],
                    arizonia: ['Arizonia', 'cursive'],
                    libre: ['Libre Bodoni', 'serif'],
                },
                colors: {
                    primary: '#1E3A8A',
                },
                spacing: {
                    '15': '60px',
                    '25': '100px',
                    '33.75': '135px',
                    '50': '200px',
                    '75': '300px',
                    '87': '348px',
                    '12.5': '50px',
                    '3.75': '15px',
                    '8.75': '35px',
                    '2.5': '10px',
                    '7': '28px',
                    '3.75': '15px'
                }
            },
        },
    };
</script>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Besley', serif;
        background-color: #fff;
        line-height: 1.4;
    }

    .main-content {
        margin-top: 280px;
        padding: 40px 60px;
        display: grid;
        grid-template-columns: 280px 1fr 300px;
        gap: 40px;
        max-width: 1440px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Sidebar Left */
    .sidebar-left {
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    .section-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 16px;
        margin-bottom: 15px;
    }

    .latest-articles ul {
        list-style: none;
        font-size: 12px;
        font-weight: 500;
    }

    .latest-articles li {
        margin-bottom: 12px;
        padding-left: 16px;
        position: relative;
    }

    .latest-articles li:before {
        content: "•";
        position: absolute;
        left: 0;
    }

    .recommended-item {
        margin-bottom: 30px;
    }

    .rec-image {
        width: 100%;
        height: 160px;
        background: #f0f0f0;
        border: 1px solid #ddd;
        margin-bottom: 10px;
    }

    .rec-text {
        font-size: 12px;
        line-height: 1.4;
    }

    .most-popular ol {
        list-style: none;
        counter-reset: item;
        font-size: 13px;
        font-weight: 600;
    }

    .most-popular li {
        counter-increment: item;
        margin-bottom: 15px;
        padding-left: 30px;
        position: relative;
    }

    .most-popular li:before {
        content: counter(item);
        position: absolute;
        left: 0;
        top: 0;
        font-family: 'Arizonia', cursive;
        font-size: 24px;
        color: #666;
    }

    .content-main {
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    .breaking-news {
        display: flex;
        flex-direction: column;
    }

    .section-header {
        font-family: 'Crete Round', serif;
        font-style: italic;
        font-size: 24px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(0,0,0,0.5);
    }

    .breaking-main {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .breaking-image {
        width: 100%;
        height: 300px;
        background: #f0f0f0;
        border: 1px solid #ddd;
    }

    .breaking-item {
        margin-bottom: 30px;
    }

    .article-date {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 12px;
        font-weight: 200;
        color: #666;
        margin-bottom: 8px;
    }

    .article-title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .article-excerpt {
        font-size: 12px;
        line-height: 1.4;
        margin-bottom: 10px;
    }

    .read-more {
        font-family: 'Bebas Neue', sans-serif;
        text-decoration: underline;
        font-size: 14px;
        cursor: pointer;
    }

    /* Sidebar Right */
    .sidebar-right {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .daily-feed-item {
        margin-bottom: 25px;
    }

    .daily-feed-title {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .daily-feed-excerpt {
        font-size: 13px;
        line-height: 1.4;
        margin-bottom: 5px;
    }

    .daily-feed-date {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 12px;
        font-weight: 200;
        color: #666;
    }

    .featured-stories {
        padding: 40px 0;
        border-top: 5px solid #000;
    }

    .featured-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(0,0,0,0.5);
    }

    .featured-title {
        font-family: 'Crete Round', serif;
        font-style: italic;
        font-size: 24px;
    }

    .see-all {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .featured-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-bottom: 40px;
    }

    .featured-item {
        display: flex;
        flex-direction: column;
    }

    .featured-image {
        width: 100%;
        height: 200px;
        background: #f0f0f0;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }

    .ping-brand {
        font-family: cursive;
        color: #ec4899;
    }
    
    .nav-active {
        background-color: #f3e8ff;
        border-bottom: 2px solid #ec4899;
    }
sete

    @media (max-width: 1200px) {
        .main-content {
            grid-template-columns: 250px 1fr 280px;
            gap: 30px;
            padding: 40px 30px;
        }

        .featured-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 900px) {
        .main-content {
            grid-template-columns: 1fr;
        }

        .featured-grid {
            grid-template-columns: 1fr;
        }
    }
</style>