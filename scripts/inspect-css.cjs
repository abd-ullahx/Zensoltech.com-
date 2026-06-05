const fs=require('fs');
const path='public/build/assets';
const files=fs.readdirSync(path).filter(f=>f.endsWith('.css'));
for(const f of files){
  const p=path+'/'+f;
  const s=fs.readFileSync(p,'utf8');
  const heroCount=(s.match(/hero/g)||[]).length;
  const sectionCount=(s.match(/hero-section/g)||[]).length;
  const pad120=(s.indexOf('padding-top:120px')>-1);
  const pad100=(s.indexOf('padding-top:100px')>-1);
  console.log(f, 'hero=',heroCount,'hero-section=',sectionCount,'pad120=',pad120,'pad100=',pad100);
}
