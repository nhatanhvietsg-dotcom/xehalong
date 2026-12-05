// Optimize licensed/user-authorized originals. Run after placing them in assets-source/.
const sharp=require('sharp'),path=require('path'),fs=require('fs');
const root=path.resolve(__dirname,'..'),dest=path.join(root,'theme/halong-journey/assets/images');
const map={hero:['halong-cc0.jpg',2560],destination:['sunset-cc0.jpg',1920],vehicle:['vehicle-exterior.webp',1600],fleet:['fleet-exterior.webp',1600],cabin:['vehicle.webp',1600]};
(async()=>{for(const [key,[name,width]] of Object.entries(map)){const file=path.join(dest,key+'.webp');await sharp(path.join(root,'assets-source',name)).rotate().resize({width,withoutEnlargement:true}).webp({quality:82,effort:5}).toFile(file);const info=await sharp(file).metadata();console.log(key,info.width,info.height,fs.statSync(file).size);}})();
