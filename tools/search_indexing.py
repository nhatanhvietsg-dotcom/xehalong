"""Publish indexable public HTML and a canonical sitemap; keep form plumbing private."""
from pathlib import Path
import re
from xml.sax.saxutils import escape

def enable_search_indexing(out, public):
    out=Path(out)
    urls=[]
    for page in sorted(out.rglob('index.html')):
        html=page.read_text()
        html=re.sub(r'<meta\b[^>]*\bname\s*=\s*[\'\"](?:robots|googlebot|bingbot)[\'\"][^>]*>','',html,flags=re.I)
        html=html.replace('<head>','<head><meta name="robots" content="index, follow, max-image-preview:large">',1)
        # Keep the supplied Google loader immediately after <head>.
        tag=re.search(r'(<script async src="https://www.googletagmanager.com/gtm.js\?id=GTM-N32PH8CZ"></script>\s*<script>.*?</script>)',html,re.S)
        if tag:
            snippet=tag[1]
            html=html.replace(snippet,'',1).replace('<head>','<head>'+snippet,1)
        page.write_text(html)
        relative=page.parent.relative_to(out).as_posix()
        urls.append(public.rstrip('/')+('/' if relative=='.' else '/'+relative+'/'))
    sitemap='<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n'
    sitemap+=''.join('  <url><loc>'+escape(url)+'</loc></url>\n' for url in urls)
    (out/'sitemap.xml').write_text(sitemap+'</urlset>\n')
    (out/'robots.txt').write_text('User-agent: *\nDisallow: /__forms.html\nAllow: /\n\nSitemap: '+public.rstrip('/')+'/sitemap.xml\n')
    headers=(out/'_headers').read_text()
    headers=re.sub(r'^  X-Robots-Tag:.*\n','',headers,flags=re.M)
    headers+='\n/__forms.html\n  X-Robots-Tag: noindex, nofollow\n'
    (out/'_headers').write_text(headers)
    return len(urls)

if __name__=='__main__':
    root=Path(__file__).resolve().parents[1]
    print('Enabled indexing for',enable_search_indexing(root/'preview','https://datxehalong.com'),'public pages.')
