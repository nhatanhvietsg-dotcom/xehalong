"""Export the static site, with Netlify Forms for the interim live booking workflow."""
from pathlib import Path
import urllib.request,urllib.parse,re,shutil,json,os
root=Path(__file__).resolve().parents[1];out=root/'preview';out.mkdir(exist_ok=True)
base=os.getenv('HJ_WORDPRESS_URL','http://localhost:3000').rstrip('/')
public=os.getenv('HJ_PREVIEW_PUBLIC_URL','https://datxehalong.com').rstrip('/')
provider=os.getenv('HJ_BOOKING_PROVIDER','netlify')
form_name='ha-long-star-booking'
fields={'Name':'name','Phone':'phone','From':'from','To':'to','Date':'date','Time':'time','Pax':'pax','Pickup':'pickup','Dropoff':'dropoff','Notes':'notes','Consent':'consent'}
paths=['/','/tuyen-xe/','/xe-ha-noi-ha-long/','/xe-ha-long-ha-noi/','/xe-noi-bai-ha-long/','/xe-ha-long-noi-bai/','/dat-ve/','/gioi-thieu/','/cam-nang/','/lien-he/','/diem-don-tra/','/chinh-sach-dat-ve/','/chinh-sach-bao-mat/','/cam-nang/di-ha-long-tu-ha-noi/','/cam-nang/chuan-bi-dat-limousine/','/cam-nang/chuan-bi-chuyen-di-ha-long/']
policies=json.loads((root/'theme/halong-journey/templates/policies.json').read_text())
paths=list(dict.fromkeys(paths+['/'+slug+'/' for slug in policies]))
# Include every published journal post so newly added service articles have real URLs.
posts=json.load(urllib.request.urlopen(base+'/wp-json/wp/v2/posts?per_page=100'))
paths=list(dict.fromkeys(paths+[urllib.parse.urlsplit(post['link']).path for post in posts]))
for path in paths:
 html=urllib.request.urlopen(base+path).read().decode()
 def config(m):
  data=json.loads(m[1]);data['preview']=provider!='netlify';data['endpoint']='';data['nonce']='';data.update({'bookingProvider':provider,'formName':form_name,'formAction':'/__forms.html','emailEndpoint':'/.netlify/functions/booking-email','policyVersion':'2026-12-08.2','hotline':'1900 3169'});return 'var HJ = '+json.dumps(data,ensure_ascii=False).replace('<','\\u003c').replace('>','\\u003e')+';'
 html=re.sub(r'var HJ = (\{[^\n]+\});',config,html)
 html=re.sub(r'<script[^>]*src=[\'"][^\'"]*(?:wp-includes|wp-content/plugins)[^>]*>.*?</script>','',html,flags=re.S)
 html=re.sub(r'<link[^>]+(?:api\.w\.org|wp-json|xmlrpc|wlwmanifest|wp-sitemap)[^>]*>','',html)
 html=re.sub(r'(<script type="application/ld\+json">)(.*?)(</script>)',lambda m:m[1]+m[2].replace(base,public).replace(base.replace('/','\\/'),public.replace('/','\\/'))+m[3],html,flags=re.S)
 # Restrict outbound script/style loads to the theme and retain existing inline local configuration.
 html=re.sub(r'<link[^>]+href=[\'"][^\'"]*(?:wp-includes|wp-content/plugins)[^>]*>','',html)
 # Keep share/canonical metadata absolute while regular navigation remains portable.
 html=re.sub(r'(<link rel="canonical" href=")[^"]+(">)',lambda m:m[1]+public+path+m[2],html)
 html=re.sub(r'(<meta property="og:url" content=")[^"]+(">)',lambda m:m[1]+public+path+m[2],html)
 html=re.sub(r'(<meta property="og:image" content=")[^"]+(">)',lambda m:m[1]+m[0].split("content=\"")[1].split("\"")[0].replace(base,public)+m[2],html)
 html=html.replace(base,'').replace('/wp-content/themes/halong-journey/assets/','/assets/')
 if provider=='netlify':
  html=html.replace('<form id="leadForm">','<form id="leadForm" name="'+form_name+'" method="POST" action="/__forms.html"><input type="hidden" name="form-name" value="'+form_name+'">')
  for suffix,name in fields.items():html=html.replace('id="lead'+suffix+'"','id="lead'+suffix+'" name="'+name+'"')
  html=html.replace('ĐÃ TIẾP NHẬN YÊU CẦU','YÊU CẦU ĐÃ GỬI')

 else:
  html=html.replace('Yêu cầu được lưu để nhân viên liên hệ xác nhận.','Bản xem giao diện chưa tiếp nhận hoặc lưu yêu cầu.').replace('Thông tin được sử dụng để xử lý yêu cầu theo chính sách bảo mật.','Bản xem giao diện tĩnh — không gửi thông tin đến nhân viên.')
  html=html.replace('</body>','<div class="demo-note">BẢN XEM GIAO DIỆN · CHƯA TIẾP NHẬN YÊU CẦU</div></body>')
 target=out/path.strip('/')/'index.html';target.parent.mkdir(parents=True,exist_ok=True);target.write_text(html)
if provider=='netlify':shutil.copyfile(root/'tools/netlify-forms.html',out/'__forms.html')
elif (out/'__forms.html').exists():(out/'__forms.html').unlink()
shutil.copytree(root/'theme/halong-journey/assets',out/'assets',dirs_exist_ok=True)
uploads=root/'wordpress/wp-content/uploads'
if uploads.exists():shutil.copytree(uploads,out/'wp-content/uploads',dirs_exist_ok=True,ignore=shutil.ignore_patterns('*.php','*.log','*.sql'))
(out/'robots.txt').write_text('User-agent: AdsBot-Google\nDisallow: /__forms.html\nAllow: /\n\nUser-agent: AdsBot-Google-Mobile\nDisallow: /__forms.html\nAllow: /\n\nUser-agent: *\nDisallow: /\n')
(out/'_headers').write_text('/*\n  X-Robots-Tag: noindex, nofollow\n  X-Content-Type-Options: nosniff\n  Referrer-Policy: strict-origin-when-cross-origin\n  Content-Security-Policy: default-src \'self\'; img-src \'self\' data: https://www.google.com https://www.google.com.vn https://googleads.g.doubleclick.net https://ad.doubleclick.net; style-src \'self\' \'unsafe-inline\'; script-src \'self\' \'unsafe-inline\' blob: https://www.googletagmanager.com https://googleads.g.doubleclick.net; connect-src \'self\' https://www.googletagmanager.com https://analytics.google.com https://stats.g.doubleclick.net https://www.google.com https://ad.doubleclick.net; font-src \'self\'; frame-ancestors \'none\'\n')
from search_indexing import enable_search_indexing
enable_search_indexing(out,public)
print('Exported',len(paths),'public pages; booking provider: '+provider+'. No WordPress API credentials or customer data.')
