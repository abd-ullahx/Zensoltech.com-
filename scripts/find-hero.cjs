const fs=require('fs');
const path='public/build/assets';
const files=fs.readdirSync(path).filter(f=>f.endsWith('.css'));
for(const f of files){
  const p=path+'/'+f;
  const s=fs.readFileSync(p,'utf8');
  const idxs=[]; let i=s.indexOf('hero-section'); while(i>-1){idxs.push(i); i=s.indexOf('hero-section', i+1);} 
  if(idxs.length){
    console.log('----',f,'found',idxs.length,'occurrences');
    idxs.forEach((pos,ii)=>{
      const start=Math.max(0,pos-120);
      const end=Math.min(s.length,pos+120);
      console.log('\n--- occurrence',ii+1,'---\n',s.slice(start,end).replace(/\n/g,' '));
    });
  }
}
