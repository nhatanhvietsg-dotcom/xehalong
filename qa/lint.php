<?php
$count=0;
foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__).'/theme/halong-journey')) as $file)if($file->isFile()&&$file->getExtension()==='php'){token_get_all(file_get_contents($file->getPathname()),TOKEN_PARSE);$count++;}
echo "PHP ".PHP_VERSION.": $count files parsed.\n";
