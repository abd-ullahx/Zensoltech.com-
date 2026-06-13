<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" 
                xmlns:html="http://www.w3.org/TR/REC-html40" 
                xmlns:sitemap="http://www.sitemaps.org/schemas/sitemap/0.9" 
                xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output method="html" version="1.0" encoding="UTF-8" indent="yes"/>
    <xsl:template match="/">
        <html lang="en">
            <head>
                <title>XML Sitemap - Zensol Tech</title>
                <meta charset="utf-8"/>
                <meta name="viewport" content="width=device-width, initial-scale=1"/>
                <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
                <style>
                    :root {
                        --bg-color: #0b0d19;
                        --card-bg: rgba(22, 28, 54, 0.4);
                        --card-border: rgba(99, 102, 241, 0.15);
                        --primary: #6366f1;
                        --primary-glow: rgba(99, 102, 241, 0.35);
                        --accent: #a855f7;
                        --text-main: #f8fafc;
                        --text-muted: #94a3b8;
                        --table-hover: rgba(99, 102, 241, 0.08);
                    }

                    * {
                        box-sizing: border-box;
                        margin: 0;
                        padding: 0;
                    }

                    body {
                        font-family: 'Plus Jakarta Sans', sans-serif;
                        background-color: var(--bg-color);
                        background-image: 
                            radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 40%),
                            radial-gradient(circle at 90% 80%, rgba(168, 85, 247, 0.15) 0%, transparent 40%);
                        background-attachment: fixed;
                        color: var(--text-main);
                        min-height: 100vh;
                        padding: 3rem 1.5rem;
                        line-height: 1.6;
                    }

                    .container {
                        max-width: 1100px;
                        margin: 0 auto;
                    }

                    header {
                        margin-bottom: 3rem;
                        text-align: center;
                        position: relative;
                    }

                    .back-link {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.5rem;
                        color: var(--text-muted);
                        text-decoration: none;
                        font-size: 0.9rem;
                        font-weight: 500;
                        margin-bottom: 1.5rem;
                        transition: color 0.2s;
                        border: 1px solid var(--card-border);
                        padding: 0.5rem 1rem;
                        border-radius: 50px;
                        background: var(--card-bg);
                        backdrop-filter: blur(10px);
                    }

                    .back-link:hover {
                        color: var(--primary);
                        border-color: var(--primary);
                        box-shadow: 0 0 10px var(--primary-glow);
                    }

                    h1 {
                        font-size: 2.5rem;
                        font-weight: 700;
                        background: linear-gradient(135deg, #fff 30%, var(--primary) 70%, var(--accent) 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        margin-bottom: 0.5rem;
                        letter-spacing: -0.5px;
                    }

                    .subtitle {
                        color: var(--text-muted);
                        font-size: 1.1rem;
                        max-width: 600px;
                        margin: 0 auto 1.5rem;
                    }

                    .stats-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                        gap: 1.5rem;
                        margin-bottom: 2.5rem;
                    }

                    .stat-card {
                        background: var(--card-bg);
                        border: 1px solid var(--card-border);
                        border-radius: 16px;
                        padding: 1.5rem;
                        text-align: center;
                        backdrop-filter: blur(12px);
                        position: relative;
                        overflow: hidden;
                    }

                    .stat-card::after {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        height: 3px;
                        background: linear-gradient(90deg, var(--primary), var(--accent));
                    }

                    .stat-value {
                        font-size: 2rem;
                        font-weight: 700;
                        color: #fff;
                        margin-top: 0.5rem;
                    }

                    .stat-label {
                        font-size: 0.85rem;
                        color: var(--text-muted);
                        text-transform: uppercase;
                        letter-spacing: 1px;
                        font-weight: 600;
                    }

                    .search-container {
                        position: relative;
                        margin-bottom: 2rem;
                        max-width: 500px;
                    }

                    .search-input {
                        width: 100%;
                        background: var(--card-bg);
                        border: 1px solid var(--card-border);
                        border-radius: 12px;
                        padding: 0.8rem 1rem 0.8rem 2.8rem;
                        color: var(--text-main);
                        font-family: inherit;
                        font-size: 1rem;
                        outline: none;
                        transition: all 0.3s;
                        backdrop-filter: blur(12px);
                    }

                    .search-input:focus {
                        border-color: var(--primary);
                        box-shadow: 0 0 15px var(--primary-glow);
                    }

                    .search-icon {
                        position: absolute;
                        left: 1rem;
                        top: 50%;
                        transform: translateY(-50%);
                        color: var(--text-muted);
                        font-size: 1.1rem;
                    }

                    .table-wrapper {
                        background: var(--card-bg);
                        border: 1px solid var(--card-border);
                        border-radius: 16px;
                        overflow: hidden;
                        backdrop-filter: blur(12px);
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
                        margin-bottom: 3rem;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                        text-align: left;
                    }

                    th {
                        background: rgba(13, 15, 29, 0.7);
                        padding: 1.2rem 1.5rem;
                        font-size: 0.85rem;
                        text-transform: uppercase;
                        letter-spacing: 1px;
                        color: var(--text-muted);
                        font-weight: 700;
                        border-bottom: 1px solid var(--card-border);
                    }

                    td {
                        padding: 1.1rem 1.5rem;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
                        font-size: 0.95rem;
                        vertical-align: middle;
                    }

                    tr:last-child td {
                        border-bottom: none;
                    }

                    tr {
                        transition: background-color 0.2s, border-color 0.2s;
                    }

                    tr:hover {
                        background-color: var(--table-hover);
                    }

                    .url-link {
                        color: var(--primary);
                        text-decoration: none;
                        font-weight: 500;
                        transition: color 0.2s;
                        word-break: break-all;
                        display: inline-flex;
                        align-items: center;
                        gap: 0.4rem;
                    }

                    .url-link:hover {
                        color: #818cf8;
                        text-decoration: underline;
                    }

                    .priority-badge {
                        display: inline-flex;
                        align-items: center;
                        padding: 0.25rem 0.6rem;
                        border-radius: 6px;
                        font-size: 0.8rem;
                        font-weight: 600;
                    }

                    .priority-high {
                        background: rgba(239, 68, 68, 0.15);
                        color: #f87171;
                        border: 1px solid rgba(239, 68, 68, 0.2);
                    }

                    .priority-med {
                        background: rgba(245, 158, 11, 0.15);
                        color: #fbbf24;
                        border: 1px solid rgba(245, 158, 11, 0.2);
                    }

                    .priority-low {
                        background: rgba(99, 102, 241, 0.15);
                        color: #818cf8;
                        border: 1px solid rgba(99, 102, 241, 0.2);
                    }

                    .date-text {
                        color: var(--text-muted);
                        font-family: monospace;
                        font-size: 0.9rem;
                    }

                    footer.site-footer {
                        text-align: center;
                        color: var(--text-muted);
                        font-size: 0.85rem;
                        padding-top: 1.5rem;
                        border-top: 1px solid rgba(255, 255, 255, 0.05);
                    }

                    @media (max-width: 768px) {
                        body {
                            padding: 1.5rem 1rem;
                        }
                        
                        th:nth-child(3), td:nth-child(3) {
                            display: none;
                        }

                        h1 {
                            font-size: 2rem;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <header>
                        <a href="/" class="back-link">
                            <i class="bi bi-arrow-left"></i> Back to Homepage
                        </a>
                        <h1>XML Sitemap</h1>
                        <p class="subtitle">Generated dynamically for search engines and user navigation. This sitemap lists the accessible URLs on Zensol Tech.</p>
                    </header>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-label">Total URLs</div>
                            <div class="stat-value" id="url-count">
                                <xsl:value-of select="count(sitemap:urlset/sitemap:url)"/>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">Primary Pages</div>
                            <div class="stat-value">
                                <xsl:value-of select="count(sitemap:urlset/sitemap:url[sitemap:priority &gt;= 0.9])"/>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">Last Updated</div>
                            <div class="stat-value" style="font-size: 1.2rem; padding: 0.6rem 0;">
                                <xsl:value-of select="substring(sitemap:urlset/sitemap:url[1]/sitemap:lastmod, 1, 10)"/>
                            </div>
                        </div>
                    </div>

                    <div class="search-container">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" id="search" class="search-input" placeholder="Search URLs..." onkeyup="filterUrls()"/>
                    </div>

                    <div class="table-wrapper">
                        <table id="sitemap-table">
                            <thead>
                                <tr>
                                    <th width="65%">URL Location</th>
                                    <th width="15%">Priority</th>
                                    <th width="20%">Last Modified</th>
                                </tr>
                            </thead>
                            <tbody>
                                <xsl:for-each select="sitemap:urlset/sitemap:url">
                                    <tr>
                                        <td>
                                            <a href="{sitemap:loc}" class="url-link" target="_blank">
                                                <i class="bi bi-link-45deg"></i>
                                                <xsl:value-of select="sitemap:loc"/>
                                            </a>
                                        </td>
                                        <td>
                                            <xsl:variable name="p" select="sitemap:priority"/>
                                            <span>
                                                <xsl:attribute name="class">
                                                    <xsl:text>priority-badge </xsl:text>
                                                    <xsl:choose>
                                                        <xsl:when test="$p &gt;= 0.9">priority-high</xsl:when>
                                                        <xsl:when test="$p &gt;= 0.7">priority-med</xsl:when>
                                                        <xsl:otherwise>priority-low</xsl:otherwise>
                                                    </xsl:choose>
                                                </xsl:attribute>
                                                <xsl:value-of select="sitemap:priority"/>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="date-text">
                                                <xsl:value-of select="sitemap:lastmod"/>
                                            </span>
                                        </td>
                                    </tr>
                                </xsl:for-each>
                            </tbody>
                        </table>
                    </div>

                    <footer class="site-footer">
                        <p>© <script>document.write(new Date().getFullYear())</script> Zensol Tech. All rights reserved. Designed for search engines and humans.</p>
                    </footer>
                </div>

                <script>
                    function filterUrls() {
                        const input = document.getElementById('search');
                        const filter = input.value.toLowerCase();
                        const table = document.getElementById('sitemap-table');
                        const tr = table.getElementsByTagName('tr');
                        let count = 0;

                        for (let i = 1; i &lt; tr.length; i++) {
                            const td = tr[i].getElementsByTagName('td')[0];
                            if (td) {
                                const txtValue = td.textContent || td.innerText;
                                if (txtValue.toLowerCase().indexOf(filter) &gt; -1) {
                                    tr[i].style.display = "";
                                    count++;
                                } else {
                                    tr[i].style.display = "none";
                                }
                            }
                        }
                        document.getElementById('url-count').textContent = count;
                    }
                </script>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>
