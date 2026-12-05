"""Export a visual-only preview. WordPress remains the source; no API/nonces/customer data exported."""
from pathlib import Path
import urllib.request,re,shutil,json
root=Path(__file__).resolve().parents[1];out=root/'preview';out.mkdir(exist_ok=True)
base='http://localhost:3000'
paths=['/','/tuyen-xe/','/xe-ha-noi-ha-long/','/xe-ha-long-ha-noi/','/xe-noi-bai-ha-long/','/xe-ha-long-noi-bai/','/dat-ve/','/gioi-thieu/','/cam-nang/','/lien-he/','/diem-don-tra/','/chinh-sach-dat-ve/','/chinh-sach-bao-mat/','/cam-nang/di-ha-long-tu-ha-noi/','/cam-nang/chuan-bi-dat-limousine/','/cam-nang/chuan-bi-chuyen-di-ha-long/']
for path in paths:
 html=urllib.request.urlopen(base+path).read().decode()
 def config(m):
  data=json.loads(m[1]);data['preview']=True;data['endpoint']='';data['nonce']='';return 'var HJ = '+json.dumps(data,ensure_ascii=False)+';'
 html=re.sub(r'var HJ = (\{[^\n]+\});',config,html)
 html=re.sub(r'<script[^>]*src=[\'"][^\'"]*(?:wp-includes|wp-content/plugins)[^>]*>.*?</script>','',html,flags=re.S)
 html=re.sub(r'<link[^>]+(?:api\.w\.org|wp-json|xmlrpc|wlwmanifest|wp-sitemap)[^>]*>','',html)
 html=re.sub(r'<script type="application/ld\+json".*?</script>','',html,flags=re.S)
 # Restrict outbound script/style loads to the theme and retain existing inline local configuration.
 html=re.sub(r'<link[^>]+href=[\'"][^\'"]*(?:wp-includes|wp-content/plugins)[^>]*>','',html)
 html=html.replace(base,'').replace('/wp-content/themes/halong-journey/assets/','/assets/')
 html=html.replace('Yêu cầu được lưu để nhân viên liên hệ xác nhận.','Bản xem giao diện chưa tiếp nhận hoặc lưu yêu cầu.').replace('Thông tin được sử dụng để xử lý yêu cầu theo chính sách bảo mật.','Bản xem giao diện tĩnh — không gửi thông tin đến nhân viên.')
 html=html.replace('</body>','<div class="demo-note">BẢN XEM GIAO DIỆN · CHƯA TIẾP NHẬN YÊU CẦU</div></body>')
 target=out/path.strip('/')/'index.html';target.parent.mkdir(parents=True,exist_ok=True);target.write_text(html)
shutil.copytree(root/'theme/halong-journey/assets',out/'assets',dirs_exist_ok=True)
uploads=root/'wordpress/wp-content/uploads'
if uploads.exists():shutil.copytree(uploads,out/'wp-content/uploads',dirs_exist_ok=True,ignore=shutil.ignore_patterns('*.php','*.log','*.sql'))
(out/'robots.txt').write_text('User-agent: *\nDisallow: /\n')
(out/'_headers').write_text('/*\n  X-Robots-Tag: noindex, nofollow\n  X-Content-Type-Options: nosniff\n  Referrer-Policy: strict-origin-when-cross-origin\n  Content-Security-Policy: default-src \'self\'; img-src \'self\' data:; style-src \'self\' \'unsafe-inline\'; script-src \'self\' \'unsafe-inline\' blob:; connect-src \'self\'; font-src \'self\'; frame-ancestors \'none\'\n')
print('Exported',len(paths),'public pages. No WordPress API credentials or customer data.')
