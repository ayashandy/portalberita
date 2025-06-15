<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Crete+Round:ital,wght@1,400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Besley:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@200;400;500&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bebas+Neue:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Arizonia:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:ital,wght@1,500&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400&display=swap" />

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

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: white;
            z-index: 1000;
            border-bottom: 1px solid #000;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 60px;
            border-bottom: 1px solid #000;
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 14px;
        }

        .date-section {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .account-section {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
        }

        .logo-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-img {
            width: 348px;
            height: 135px;
            background: #f0f0f0;
            border: 1px solid #ddd;
        }

        .world-news {
            font-family: 'Libre Bodoni', serif;
            font-style: italic;
            font-size: 40px;
            font-weight: 500;
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-input {
            width: 100%;
            padding: 8px 35px 8px 15px;
            border: 1px solid #000;
            font-family: 'Besley', serif;
            font-size: 14px;
            background: transparent;
        }

        .search-input::placeholder {
            color: #666;
        }

        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
        }

        .navigation {
            background: #fed9ea;
            padding: 20px 60px;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        .nav-menu {
            display: flex;
            justify-content: space-around;
            align-items: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 24px;
        }

        .nav-item {
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .nav-item:hover {
            opacity: 0.7;
        }

        /* Main Content */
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

        /* Main Content Area */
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

        /* Featured Stories */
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

        /* Footer */
        .footer {
            background: #f8f8f8;
            padding: 40px 60px;
            border-top: 1px solid #000;
            margin-top: 60px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1440px;
            margin: 0 auto;
        }

        .footer-text {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 14px;
            font-weight: 200;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-link {
            width: 28px;
            height: 28px;
            background: #ddd;
            border: 1px solid #ccc;
            cursor: pointer;
        }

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
                gap: 40px;
            }

            .featured-grid {
                grid-template-columns: 1fr;
            }

            .logo-nav {
                flex-direction: column;
                gap: 20px;
            }

            .search-box {
                width: 100%;
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="top-bar">
            <div class="date-section">
                <span>📅</span>
                <span>Tuesday, May 13, 2025</span>
            </div>
            <div class="account-section">
                <span>👤</span>
                <span>Account</span>
            </div>
        </div>

        <div class="logo-nav">
            <div class="logo">
                <div class="logo-img"></div>
                <h1 class="world-news">WORLD NEWS</h1>
            </div>
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Search here....">
                <button class="search-btn">🔍</button>
            </div>
        </div>

        <nav class="navigation">
            <div class="nav-menu">
                <div class="nav-item">HOME</div>
                <div class="nav-item">POLITICS</div>
                <div class="nav-item">FASHION</div>
                <div class="nav-item">SPORTS</div>
                <div class="nav-item">TECH</div>
                <div class="nav-item">MORE ▼</div>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <aside class="sidebar-left">
            <div class="latest-articles">
                <h3 class="section-title">LATEST ARTICLES</h3>
                <ul>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                </ul>
            </div>

            <div class="recommended">
                <h3 class="section-title">RECOMMENDED</h3>
                <div class="recommended-item">
                    <div class="rec-image"></div>
                    <div class="rec-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud</div>
                </div>
                <div class="recommended-item">
                    <div class="rec-image"></div>
                    <div class="rec-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud</div>
                </div>
                <div class="recommended-item">
                    <div class="rec-image"></div>
                    <div class="rec-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud</div>
                </div>
            </div>

            <div class="most-popular">
                <h3 class="section-title">MOST POPULAR</h3>
                <ol>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                </ol>
            </div>
        </aside>

        <main class="content-main">
            <section class="breaking-news">
                <h2 class="section-header">Breaking News</h2>
                <div class="breaking-main">
                    <div class="breaking-image"></div>
                    <div class="breaking-item">
                        <div class="article-date">23 MAY 2023 |</div>
                        <h3 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h3>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud</p>
                        <div class="read-more">READ MORE</div>
                    </div>
                    <div class="breaking-item">
                        <div class="article-date">23 MAY 2023 |</div>
                        <h3 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h3>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud</p>
                        <div class="read-more">READ MORE</div>
                    </div>
                    <div class="breaking-item">
                        <div class="article-date">23 MAY 2023 |</div>
                        <h3 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h3>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud</p>
                        <div class="read-more">READ MORE</div>
                    </div>
                </div>
            </section>

            <section class="featured-stories">
                <div class="featured-header">
                    <h2 class="featured-title">Featured Stories</h2>
                    <div class="see-all">
                        <span>See All</span>
                        <span>→</span>
                    </div>
                </div>
                <div class="featured-grid">
                    <div class="featured-item">
                        <div class="featured-image"></div>
                        <div class="article-date">23 MAY 2021 |</div>
                        <h4 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                    <div class="featured-item">
                        <div class="featured-image"></div>
                        <div class="article-date">23 MAY 2021 |</div>
                        <h4 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                    <div class="featured-item">
                        <div class="featured-image"></div>
                        <div class="article-date">23 MAY 2021 |</div>
                        <h4 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                    <div class="featured-item">
                        <div class="featured-image"></div>
                        <div class="article-date">23 MAY 2021 |</div>
                        <h4 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                    <div class="featured-item">
                        <div class="featured-image"></div>
                        <div class="article-date">23 MAY 2021 |</div>
                        <h4 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                    <div class="featured-item">
                        <div class="featured-image"></div>
                        <div class="article-date">23 MAY 2021 |</div>
                        <h4 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                        <p class="article-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                </div>
            </section>
        </main>

        <aside class="sidebar-right">
            <div class="daily-feed">
                <h3 class="section-header">Daily Feed</h3>
                <div class="daily-feed-item">
                    <div class="daily-feed-date">23 MAY 2021 |</div>
                    <h4 class="daily-feed-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                    <p class="daily-feed-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="daily-feed-item">
                    <div class="daily-feed-date">23 MAY 2021 |</div>
                    <h4 class="daily-feed-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                    <p class="daily-feed-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="daily-feed-item">
                    <div class="daily-feed-date">23 MAY 2021 |</div>
                    <h4 class="daily-feed-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                    <p class="daily-feed-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="daily-feed-item">
                    <div class="daily-feed-date">23 MAY 2021 |</div>
                    <h4 class="daily-feed-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                    <p class="daily-feed-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="daily-feed-item">
                    <div class="daily-feed-date">23 MAY 2021 |</div>
                    <h4 class="daily-feed-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h4>
                    <p class="daily-feed-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>
        </aside>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-text">
                <div class="logo">
                    <div class="logo-img" style="width: 200px; height: 60px;"></div>
                    <span style="font-family: 'Libre Bodoni', serif; font-style: italic; font-size: 24px;">WORLD NEWS</span>
                </div>
                <p style="margin-top: 15px;">🔗 Copyright © 2024 - The News - All rights reserved</p>
            </div>
            <div class="social-links">
                <div class="social-link"></div>
                <div class="social-link"></div>
                <div class="social-link"></div>
                <div class="social-link"></div>
                <div class="social-link"></div>
            </div>
        </div>
    </footer>
</body>
</html>
