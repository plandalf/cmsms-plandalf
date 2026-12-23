const assert = require('node:assert/strict');
const fields = [
    ['type','checkout','checkout embed timer'], ['link','https://example.org/a-b','checkout embed'],
    ['label','Buy "now"','checkout'], ['timer','spring','timer'], ['frame','bar','timer'],
    ['frame','slideout','checkout'],['timer','sale','checkout'],['align','right','checkout'],
    ['size','wide','checkout'],['class','red btn','checkout'],['mode','test','checkout embed']
].map(([field,value,kinds]) => ({
    dataset:{field},value,parentElement:{parentElement:{dataset:{for:kinds},style:{}}}
}));
const [type] = fields;
let refresh, insert;
type.addEventListener = (_,fn) => refresh = fn;
const error = {};
const box = {
    querySelector: s => s.includes('type') ? type : s.includes('alert') ? error : {addEventListener: (_,fn) => insert = fn},
    querySelectorAll: s => s.includes('for') ? fields.map(f => f.parentElement.parentElement) : fields
};
const area = {select(){}};
global.document = {querySelector:s=>s==='#plandalf-result'?area:box};
require('../editor.js');
const tags = [];
for (const kind of ['checkout','embed','timer']) {
    type.value=kind; refresh(); insert();
    assert.ok(area.value.startsWith('{cms_module module="Plandalf" action="'+kind+'"'));
    tags.push(area.value);
}
assert.equal(tags[2],'{cms_module module="Plandalf" action="timer" timer="spring" frame="bar"}');
assert.equal(tags[1],'{cms_module module="Plandalf" action="embed" link="a-b" mode="test"}');
fields[3].value='../bad'; refresh(); insert();
assert.equal(error.hidden,false);
assert.equal(area.value,'');
console.log(JSON.stringify(tags));
