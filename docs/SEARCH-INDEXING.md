# Production search indexing

Enabled at the owner's request on 2026-12-18. The previous preview configuration blocked crawlers in robots.txt, HTML robot meta tags, and global X-Robots-Tag headers in both Netlify configuration and exported headers.

Public HTML now allows indexing and following links. robots.txt allows crawling and advertises https://datxehalong.com/sitemap.xml, containing the 24 canonical public URLs. The hidden Netlify form endpoint retains noindex/nofollow and a crawl exclusion. No customer data is included in the sitemap.

The export runs tools/search_indexing.py so future exports preserve production indexing. WordPress staging's own search visibility remains separate. The GTM snippet remains immediately after head and occurs once per page. Search engines decide when to recrawl and display content; this change does not establish Search Console ownership or submit a URL inspection request.
