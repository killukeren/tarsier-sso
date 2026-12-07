import{c as e,i as t,s as n}from"./TsLogo-yWt7Xy8L.js";var r=e(n(),1),i=e=>(e.match(/\d+[xX]\d+|[A-Z]?[a-z]+|[A-Z]|\d+/g)??[]).join(`-`).toLowerCase();function a(e,t,n=[]){if(t==null)throw Error(`[lucide]: iconNode is required when icon name is used`);return{name:i(e),size:24,node:t,...n.length>0?{aliases:n}:{}}}var o=e=>{let t=``,n=!1;for(let r of e)r===`-`||r===`_`||r<=` `?n=t.length>0:(t.length===0?t+=r.toLowerCase():t+=n?r.toUpperCase():r,n=!1);return t},s=e=>{let t=o(e);return t.charAt(0).toUpperCase()+t.slice(1)},c=(...e)=>{let t=new Set;for(let n of e)if(typeof n==`string`)for(let e of n.split(/\s+/))e&&t.add(e);return[...t].join(` `)},l={xmlns:`http://www.w3.org/2000/svg`,width:24,height:24,viewBox:`0 0 24 24`,fill:`none`,stroke:`currentColor`,"stroke-width":2,"stroke-linecap":`round`,"stroke-linejoin":`round`};function u(e){return e!=null}function d(e,t={}){let n=t.attributeNames??{},r=e=>n[e]??e,i=e.size??e.width??l.width,a=e.size??e.height??l.height,o=e.aliases?.filter(e=>typeof e==`string`&&e.trim()!==``).map(e=>`lucide-${e}`)??[],s=[...e.name?[`lucide-${e.name}`]:[],...o],d=t.className?.split(` `).filter(Boolean)??[],f=t.includeDefaultClasses===!1?c(...d):c(`lucide`,...s,...d),p=t.strokeWidth??l[`stroke-width`];if(t.absoluteStrokeWidth){let n=Number(p)*Number(e.size??e.width??l.width)/Number(t.size??t.width??l.width);Number.isFinite(n)&&(p=n)}return[`svg`,{...Object.entries(l).reduce((e,[t,n])=>(e[r(t)]=n,e),{}),...`color`in t&&t.color&&{[r(`stroke`)]:t.color},...`size`in t&&u(t.size)&&{[r(`width`)]:t.size,[r(`height`)]:t.size},...`width`in t&&u(t.width)&&{[r(`width`)]:t.width},...`height`in t&&u(t.height)&&{[r(`height`)]:t.height},[r(`stroke-width`)]:p,...f&&{[r(`class`)]:f},[r(`viewBox`)]:`0 0 ${i} ${a}`,...t.hasA11yProp===!1?{[r(`aria-hidden`)]:`true`}:{},...`attributes`in t&&t.attributes},e.node.map(e=>{let[n,i,a]=e,o=t.nonScalingStroke?{[r(`vector-effect`)]:`non-scaling-stroke`,...i}:i;return a?[n,o,a]:[n,o]})]}function f(e,t={}){return d(e,{...t,attributeNames:{...t.attributeNames,class:`className`,"stroke-width":`strokeWidth`,"stroke-linecap":`strokeLinecap`,"stroke-linejoin":`strokeLinejoin`,"vector-effect":`vectorEffect`}})}var p=e=>{if(typeof e!=`object`||!e)return!1;for(let t in e)if(Object.prototype.hasOwnProperty.call(e,t)&&(t.startsWith(`aria-`)||t===`role`||t===`title`)&&e[t]!=null)return!0;return!1},m=(0,r.createContext)({}),h=()=>(0,r.useContext)(m),g=(0,r.forwardRef)(({color:e,size:t,width:n,height:i,strokeWidth:a,absoluteStrokeWidth:o,nonScalingStroke:s,className:l=``,children:u,iconNode:d=[],icon:m={node:d,aliases:[],size:24},...g},_)=>{let{size:v=24,strokeWidth:y=2,absoluteStrokeWidth:b=!1,nonScalingStroke:x=!1,color:S=`currentColor`,className:C=``}=h()??{},w=p(g),[T,E,D=[]]=f(m,{color:e??S,width:n??t??v,height:i??t??v,strokeWidth:a??y,absoluteStrokeWidth:o??b,nonScalingStroke:s??x,className:c(C,l),hasA11yProp:w,attributes:g});return(0,r.createElement)(T,{ref:_,...E},[...D.map(([e,t])=>(0,r.createElement)(e,t)),...Array.isArray(u)?u:[u]])});function _(e,t=[],n=[]){let i=typeof e==`string`?a(e,t,n):e,o=(0,r.forwardRef)(({className:e,...t},n)=>(0,r.createElement)(g,{ref:n,icon:i,className:e,...t}));return i.name&&(o.displayName=s(i.name)),o}var v={name:`check`,size:24,node:[[`path`,{d:`M20 6 9 17l-5-5`,key:`1gmf2c`}]]};v.node;var y=_(v),b={name:`circle-check`,size:24,node:[[`circle`,{cx:`12`,cy:`12`,r:`10`,key:`1mglay`}],[`path`,{d:`m16 9-5.5 5.5L8 12`,key:`xofnsj`}]],aliases:[`check-circle-2`]};b.node;var x=_(b),S={name:`copy`,size:24,node:[[`rect`,{width:`14`,height:`14`,x:`8`,y:`8`,rx:`2`,ry:`2`,key:`17jyea`}],[`path`,{d:`M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2`,key:`zix9uf`}]]};S.node;var C=_(S),w={name:`file-code-corner`,size:24,node:[[`path`,{d:`M4 12.15V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.706.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2h-3.35`,key:`1wthlu`}],[`path`,{d:`M14 2v5a1 1 0 0 0 1 1h5`,key:`wfsgrz`}],[`path`,{d:`m5 16-3 3 3 3`,key:`331omg`}],[`path`,{d:`m9 22 3-3-3-3`,key:`lsp7cz`}]],aliases:[`file-code-2`]};w.node;var T=_(w),E={name:`key-round`,size:24,node:[[`path`,{d:`M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z`,key:`1s6t7t`}],[`circle`,{cx:`16.5`,cy:`7.5`,r:`.5`,fill:`currentColor`,key:`w0ekpg`}]]};E.node;var D=_(E),O={name:`layers`,size:24,node:[[`path`,{d:`M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z`,key:`zw3jo`}],[`path`,{d:`M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12`,key:`1wduqc`}],[`path`,{d:`M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17`,key:`kqbvx6`}]],aliases:[`layers-3`]};O.node;var k=_(O),A={name:`lock`,size:24,node:[[`rect`,{width:`18`,height:`11`,x:`3`,y:`11`,rx:`2`,ry:`2`,key:`1w4ew1`}],[`path`,{d:`M7 11V7a5 5 0 0 1 10 0v4`,key:`fwvmzm`}]]};A.node;var j=_(A),M={name:`refresh-cw`,size:24,node:[[`path`,{d:`M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8`,key:`v9h5vc`}],[`path`,{d:`M21 3v5h-5`,key:`1q7to0`}],[`path`,{d:`M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16`,key:`3uifl3`}],[`path`,{d:`M8 16H3v5`,key:`1cv678`}]]};M.node;var N=_(M),P=t(),F=/(\/\/.*$|#.*$|'(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*"|`(?:\\.|[^`\\])*`|\$[A-Za-z_]\w*|\b(?:use|class|public|private|function|return|if|try|catch|async|await|const|let|export|new|throw|true|false|null|array|string|int|bool)\b|\b[A-Z][A-Za-z0-9_]*\b|\b[a-z_][A-Za-z0-9_]*(?=\s*\())/gm;function I(e){let t=[],n=0,r;for(F.lastIndex=0;(r=F.exec(e))!==null;){r.index>n&&t.push(e.slice(n,r.index));let i=r[0],a=`text-zinc-200`;a=i.startsWith(`//`)||i.startsWith(`#`)?`text-zinc-500 italic`:i.startsWith(`'`)||i.startsWith(`"`)||i.startsWith("`")?`text-emerald-400`:i.startsWith(`$`)?`text-orange-200`:/^(use|class|public|private|function|return|if|try|catch|async|await|const|let|export|new|throw|true|false|null|array|string|int|bool)$/.test(i)?`text-[#FF6B42] font-medium`:/^[A-Z]/.test(i)?`text-amber-300`:`text-sky-300`,t.push((0,P.jsx)(`span`,{className:a,children:i},`${r.index}-${i}`)),n=F.lastIndex}return n<e.length&&t.push(e.slice(n)),t.length>0?t:[` `]}var L=({code:e,filename:t,language:n})=>{let[i,a]=(0,r.useState)(!1),o=e.split(`
`);return(0,P.jsxs)(`div`,{className:`overflow-hidden rounded-xl border border-white/[0.1] bg-[#09090b]/90 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]`,children:[(0,P.jsxs)(`div`,{className:`flex items-center justify-between border-b border-white/[0.08] bg-white/[0.03] px-4 py-2.5`,children:[(0,P.jsxs)(`div`,{className:`flex items-center gap-2 font-mono text-xs text-zinc-300`,children:[(0,P.jsx)(T,{className:`h-3.5 w-3.5 text-[#FF4F18]`}),(0,P.jsx)(`span`,{children:t})]}),(0,P.jsxs)(`div`,{className:`flex items-center gap-2`,children:[(0,P.jsx)(`span`,{className:`rounded border border-white/10 bg-white/[0.04] px-2 py-0.5 font-mono text-[10px] uppercase tracking-wider text-zinc-400`,children:n}),(0,P.jsxs)(`button`,{type:`button`,onClick:async()=>{await navigator.clipboard.writeText(e),a(!0),setTimeout(()=>a(!1),1800)},className:`inline-flex items-center gap-1.5 rounded-md border border-white/10 bg-white/[0.04] px-2.5 py-1 text-xs text-zinc-300 transition-colors hover:bg-white/[0.1] hover:text-white`,children:[i?(0,P.jsx)(y,{className:`h-3.5 w-3.5 text-emerald-400`}):(0,P.jsx)(C,{className:`h-3.5 w-3.5`}),i?`Copied`:`Copy`]})]})]}),(0,P.jsx)(`div`,{className:`overflow-x-auto p-4 font-mono text-xs leading-relaxed`,children:(0,P.jsx)(`table`,{className:`w-full border-collapse`,children:(0,P.jsx)(`tbody`,{children:o.map((e,t)=>(0,P.jsxs)(`tr`,{className:`hover:bg-white/[0.02]`,children:[(0,P.jsx)(`td`,{className:`w-9 select-none pr-4 text-right align-top text-zinc-600`,children:t+1}),(0,P.jsx)(`td`,{className:`whitespace-pre text-zinc-200`,children:I(e)})]},t))})})})]})},ee=`#version 300 es
in vec2 aPos;
out vec2 vUv;
void main() {
  vUv = aPos * 0.5 + 0.5;
  gl_Position = vec4(aPos, 0.0, 1.0);
}`,R=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 o;
`,te=`${R}
uniform sampler2D uTexture;
void main() { o = texture(uTexture, vUv); }`,ne=`${R}
uniform sampler2D uTexture;
uniform vec2 uDelta;
void main() {
  vec4 c = texture(uTexture, vUv) * 0.1633;
  vec2 d = uDelta;
  c += (texture(uTexture, vUv - d) + texture(uTexture, vUv + d)) * 0.1531; d += uDelta;
  c += (texture(uTexture, vUv - d) + texture(uTexture, vUv + d)) * 0.12245; d += uDelta;
  c += (texture(uTexture, vUv - d) + texture(uTexture, vUv + d)) * 0.0918; d += uDelta;
  c += (texture(uTexture, vUv - d) + texture(uTexture, vUv + d)) * 0.051;
  o = c;
}`,re=`${R}
uniform sampler2D uLow, uPrev;
uniform vec2 uTexel;
uniform vec4 uFrom, uTo;
uniform float uPush;
uniform vec3 uFade;
uniform vec2 uVel;
vec2 segment(vec2 p, vec2 a, vec2 b) {
  vec2 pa = p - a, ba = b - a;
  float h = clamp(dot(pa, ba) / max(dot(ba, ba), 1e-6), 0.0, 1.0);
  return vec2(length(pa - ba * h), h);
}
void main() {
  vec2 s = segment(gl_FragCoord.xy, uFrom.xy, uTo.xy);
  vec2 rw = mix(uFrom.zw, uTo.zw, s.y);
  float d = (1.0 - smoothstep(-0.01, max(rw.x, 1e-4), s.x)) * step(1e-4, rw.x);
  vec2 push = (0.5 - texture(uLow, vUv).xy) * uPush;
  vec4 data = texture(uPrev, vUv + push * uTexel);
  data.xy -= 0.5;
  vec4 delta = (uFade.xxyz - 1.0) * data;
  delta += vec4(uVel * d, rw.yy * d);
  delta.zw = sign(delta.zw) * max(vec2(0.004), abs(delta.zw));
  data += delta;
  data.xy += 0.5;
  o = clamp(data, 0.0, 1.0);
}`,ie=`${R}
uniform sampler2D uPaint, uMask, uLow;
uniform vec2 uPaintTexel, uMaskTexel;
uniform float uDisp, uSeed, uTime, spill, still;
uniform vec3 outline, c0, c1, c2, c3;
vec3 ramp(vec3 deep, vec3 light, float x) {
  vec3 c = mix(vec3(0.0), deep, smoothstep(0.08, 0.42, x));
  c = mix(c, light, smoothstep(0.42, 0.78, x));
  return mix(c, vec3(1.0), smoothstep(0.93, 1.0, x));
}
vec4 paint(vec2 uv) {
  if (still > 0.5) return vec4(0.5, 0.5, 0.0, 0.0);
  return texture(uPaint, uv);
}
float weightAt(vec2 p) { vec4 d = paint(p); return (d.z + d.w) * 0.5; }
vec3 scene(vec2 p) {
  vec2 q = p * vec2(4.2, 2.6);
  q += 0.5 * sin(q.yx * 1.1 + vec2(uTime * 0.16, -uTime * 0.12));
  q += 0.22 * sin(q.yx * 2.7 - uTime * 0.1);
  float phase = q.x * 2.6 + 1.7 * sin(q.y * 1.3 + q.x * 0.4);
  float v = 0.5 + 0.5 * sin(phase);
  float k = floor((phase - 1.5708) / 6.2832 + 0.5);
  float warm = mod(k, 2.0);
  float light = pow(v, 2.4);
  return mix(ramp(c0, c1, light), ramp(c2, c3, light), warm);
}
float hash(vec2 p) { return fract(sin(dot(p, vec2(12.9898, 78.233))) * 43758.5453); }
float edgeAt(vec2 p) {
  vec2 t = uMaskTexel * 1.5;
  float ex = texture(uMask, p + vec2(t.x, 0.0)).r - texture(uMask, p - vec2(t.x, 0.0)).r;
  float ey = texture(uMask, p + vec2(0.0, t.y)).r - texture(uMask, p - vec2(0.0, t.y)).r;
  return smoothstep(0.15, 0.8, length(vec2(ex, ey)));
}
void main() {
  float inside = texture(uMask, vUv).r;
  float ex = texture(uMask, vUv + vec2(uMaskTexel.x, 0.0)).r - texture(uMask, vUv - vec2(uMaskTexel.x, 0.0)).r;
  float ey = texture(uMask, vUv + vec2(0.0, uMaskTexel.y)).r - texture(uMask, vUv - vec2(0.0, uMaskTexel.y)).r;
  float edge = smoothstep(0.2, 0.8, length(vec2(ex, ey)));
  vec4 data = paint(vUv);
  float weight = (data.z + data.w) * 0.5;
  vec3 rgb = vec3(0.0);
  vec3 rim = vec3(0.0);
  float a = 0.0;
  float cover = smoothstep(0.004, 0.12, weight);
  if (weight > 0.004) {
    vec2 vel = (0.5 - data.xy - 0.001) * 2.0 * weight;
    float bn = hash(gl_FragCoord.xy + uSeed);
    vec2 e = uPaintTexel * 2.5;
    vec2 g = vec2(weightAt(vUv + vec2(e.x, 0.0)) - weightAt(vUv - vec2(e.x, 0.0)), weightAt(vUv + vec2(0.0, e.y)) - weightAt(vUv - vec2(0.0, e.y)));
    vec3 n = normalize(vec3(-g * 10.0, 1.0));
    float body = smoothstep(0.0, 0.5, weight);
    vec2 refr = n.xy * 0.09 * body;
    vec4 soft = still > 0.5 ? vec4(0.5, 0.5, 0.0, 0.0) : texture(uLow, vUv);
    float softWeight = (soft.z + soft.w) * 0.5;
    float age = clamp(soft.z - soft.w, 0.0, 1.0);
    vec2 look = vUv * 0.3 + n.xy * 0.6 * body + (0.5 - soft.xy) * 2.2 + vec2(0.9, -0.5) * softWeight + vec2(age * 1.8, age * 0.45);
    vec2 velocity = vel * 6.0 * uPaintTexel;
    vec2 p = look + bn * velocity;
    vec2 disp = (refr * uDisp * 4.0 + velocity * uDisp * 2.0 + n.xy * uDisp * 0.04) * mix(0.2, 1.0, body);
    vec3 col = vec3(0.0);
    for (int i = 0; i < 9; i++) {
      vec2 q = p + velocity * 2.0 * float(i);
      col.r += scene(q + disp).r;
      col.g += scene(q).g;
      col.b += scene(q - disp).b;
    }
    col /= 9.0;
    float fres = pow(1.0 - n.z, 1.2);
    col *= 0.42 + fres * 2.2;
    col += vec3(0.13, 0.15, 0.18) * body * (0.7 + fres) * (1.0 - min(1.0, max(col.r, max(col.g, col.b))));
    col += sin(vec3(vel.x + vel.y) * 40.0 + vec3(0.0, 2.0, 4.0) * 0.5 + bn * 0.6) * (1.0 - smoothstep(-0.9, 0.4, weight)) * max(abs(vel.x), abs(vel.y)) * 0.6;
    float spec = pow(max(dot(n, normalize(vec3(-0.45, 0.6, 0.9))), 0.0), 28.0);
    col += vec3(1.0, 0.98, 0.95) * spec * 1.0 * body;
    col = max(col, 0.0);
    vec2 rq = vUv - n.xy * uMaskTexel * 3.0;
    vec2 rd = (n.xy * 2.0 + normalize(vel + 1e-5) * 1.5) * uMaskTexel * (0.5 + uDisp * 10.0) * mix(0.3, 1.0, body);
    vec3 rgbRim = vec3(edgeAt(rq + rd), edgeAt(rq), edgeAt(rq - rd));
    rim = mix(vec3(dot(rgbRim, vec3(0.333))), rgbRim, 0.6) * smoothstep(0.03, 0.3, weight) * (0.5 + fres);
    float show = mix(spill * smoothstep(0.02, 0.45, weight), 1.0, inside);
    col = mix(mix(vec3(dot(col, vec3(0.3, 0.59, 0.11))), col, 0.45) * 0.7, col, inside);
    rgb = col * cover * show;
    a = clamp(max(max(rgb.r, rgb.g), rgb.b) + cover * 0.3 * show, 0.0, 1.0);
  }
  float w = fract((vUv.x + uTime * 0.25) / 1.5);
  float sweep = smoothstep(0.0, 0.14, w) * (1.0 - smoothstep(0.44, 0.6, w));
  vec3 tint = mix(vec3(1.0, 0.8, 0.74), vec3(1.0), sweep);
  float lineK = mix(0.1, 1.0, sweep);
  vec3 line = outline * tint * lineK;
  rgb += line * edge * (1.0 - cover);
  rgb += rim * 0.85;
  float fill = (1.0 - sweep) * 0.004 * inside * (1.0 - cover);
  rgb += vec3(fill);
  a = max(a, max(max(line.r, line.g), line.b) * edge);
  a = max(a, fill);
  a = max(a, max(rim.r, max(rim.g, rim.b)) * 0.85);
  o = vec4(rgb, a);
}`,ae=e=>{let t=parseInt(e.replace(`#`,``),16);return[(t>>16&255)/255,(t>>8&255)/255,(t&255)/255]};function z({lines:e,colors:t=[`#0a45ff`,`#22d3ee`,`#e8321f`,`#ff8a1f`],spill:n=.16,linger:i=1,swirl:a=1,aberration:o=50,mark:s,outline:c=`rgba(255,255,255,0.2)`,className:l=``}){let u=(0,r.useRef)(null),d=(0,r.useRef)(null),f=(0,r.useRef)({colors:t,spill:n,linger:i,swirl:a,aberration:o,outline:c});(0,r.useEffect)(()=>{f.current={colors:t,spill:n,linger:i,swirl:a,aberration:o,outline:c}});let p=e.join(`
`),m=s?JSON.stringify(s):``;return(0,r.useEffect)(()=>{let e=u.current,t=d.current,n=matchMedia(`(prefers-reduced-motion: reduce)`).matches,r=t.getContext(`webgl2`,{premultipliedAlpha:!0,alpha:!0,antialias:!1});if(!r)return;let i=r.getExtension(`EXT_color_buffer_float`),a=n||!i,o=p.split(`
`),s=m?JSON.parse(m):null,c=(e,t)=>{let n=r.createShader(e);return r.shaderSource(n,t),r.compileShader(n),r.getShaderParameter(n,r.COMPILE_STATUS)||console.warn(`FluidType shader:`,r.getShaderInfoLog(n)),n},l=c(r.VERTEX_SHADER,ee),h=[l],g=e=>{let t=c(r.FRAGMENT_SHADER,e);h.push(t);let n=r.createProgram();r.attachShader(n,l),r.attachShader(n,t),r.bindAttribLocation(n,0,`aPos`),r.linkProgram(n);let i={},a=r.getProgramParameter(n,r.ACTIVE_UNIFORMS);for(let e=0;e<a;e++){let t=r.getActiveUniform(n,e).name;i[t]=r.getUniformLocation(n,t)}return{p:n,u:i}},_={copy:g(te),blur:g(ne),paint:g(re),display:g(ie)},v=r.createVertexArray();r.bindVertexArray(v);let y=r.createBuffer();r.bindBuffer(r.ARRAY_BUFFER,y),r.bufferData(r.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),r.STATIC_DRAW),r.enableVertexAttribArray(0),r.vertexAttribPointer(0,2,r.FLOAT,!1,0,0);let b=[],x=(e,t)=>{let n=r.createTexture();r.bindTexture(r.TEXTURE_2D,n),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_MIN_FILTER,r.LINEAR),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_MAG_FILTER,r.LINEAR),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_WRAP_S,r.CLAMP_TO_EDGE),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_WRAP_T,r.CLAMP_TO_EDGE),r.texImage2D(r.TEXTURE_2D,0,r.RGBA16F,e,t,0,r.RGBA,r.HALF_FLOAT,null);let i=r.createFramebuffer();r.bindFramebuffer(r.FRAMEBUFFER,i),r.framebufferTexture2D(r.FRAMEBUFFER,r.COLOR_ATTACHMENT0,r.TEXTURE_2D,n,0),r.viewport(0,0,e,t),r.clearColor(.5,.5,0,0),r.clear(r.COLOR_BUFFER_BIT);let a={tex:n,fbo:i,w:e,h:t};return b.push(a),a},S=()=>{b.forEach(e=>{r.deleteTexture(e.tex),r.deleteFramebuffer(e.fbo)}),b.length=0},C=0,w=0,T=1,E=null,D=null,O=null,k=null,A=r.createTexture(),j=e=>{e?(r.viewport(0,0,e.w,e.h),r.bindFramebuffer(r.FRAMEBUFFER,e.fbo)):(r.viewport(0,0,t.width,t.height),r.bindFramebuffer(r.FRAMEBUFFER,null)),r.drawArrays(r.TRIANGLES,0,3)},M=(e,t)=>(r.activeTexture(r.TEXTURE0+e),r.bindTexture(r.TEXTURE_2D,t.tex),e),N=()=>{let n=document.createElement(`canvas`);n.width=t.width,n.height=t.height;let i=n.getContext(`2d`),a=getComputedStyle(e),c=a.fontFamily,l=a.fontWeight,u=parseFloat(a.letterSpacing)/parseFloat(a.fontSize)||0,d=e=>{i.font=`${l} ${e}px ${c}`,`letterSpacing`in i&&(i.letterSpacing=`${u*e}px`)},f=1.08,p=.2,m=(e,t)=>{d(e);let n=i.measureText(`H`).actualBoundingBoxAscent;return i.measureText(o[t]).width+(s&&t===0?n*f+e*p:0)},h=Math.max(...o.map((e,t)=>m(100,t))),g=Math.min(n.width*.92*100/Math.max(1,h),n.height*.86/(o.length*.86));d(g);let _=i.measureText(`H`).actualBoundingBoxAscent,v=g*.86,y=n.height/2-v*(o.length-1)/2;i.textAlign=`left`,i.textBaseline=`alphabetic`,i.fillStyle=`rgb(255,0,0)`,i.strokeStyle=`rgb(255,0,0)`,o.forEach((e,t)=>{let r=y+t*v,a=n.width/2-m(g,t)/2;if(d(g),s&&t===0){let e=_*f;i.save(),i.translate(a+e/2,r),i.scale(e/100,e/100),s.paths.forEach(e=>i.fill(new Path2D(e))),s.cut&&(i.globalCompositeOperation=`destination-out`,i.lineWidth=s.cutWidth??2.6,i.stroke(new Path2D(s.cut)),i.globalCompositeOperation=`source-over`,i.fill(new Path2D(s.cut))),i.restore(),a+=e+g*p}i.fillText(e,a,r+_/2)}),r.bindTexture(r.TEXTURE_2D,A),r.pixelStorei(r.UNPACK_FLIP_Y_WEBGL,!0),r.texImage2D(r.TEXTURE_2D,0,r.RGBA,r.RGBA,r.UNSIGNED_BYTE,n),r.pixelStorei(r.UNPACK_FLIP_Y_WEBGL,!1),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_MIN_FILTER,r.LINEAR),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_MAG_FILTER,r.LINEAR),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_WRAP_S,r.CLAMP_TO_EDGE),r.texParameteri(r.TEXTURE_2D,r.TEXTURE_WRAP_T,r.CLAMP_TO_EDGE)},P={x:0,y:0},F={x:0,y:0},I=!1,L=!0,R=0,z=[0,0,0,0],B=[0,0,0,0],V=[0,0],H=()=>{if(C=e.clientWidth,w=e.clientHeight,T=Math.min(1.5,window.devicePixelRatio||1),t.width=Math.max(1,Math.round(C*T)),t.height=Math.max(1,Math.round(w*T)),!a){S();let e=Math.max(16,Math.round(C/4)),t=Math.max(16,Math.round(w/4)),n=Math.max(8,Math.round(C/8)),r=Math.max(8,Math.round(w/8));E=x(e,t),D=x(e,t),O=x(n,r),k=x(n,r),V[0]=V[1]=0,L=!0}document.fonts.ready.then(()=>{le||(N(),Q(!0))}),N()},oe=e=>{if(!E||!D||!O||!k)return;let{linger:t,swirl:n}=f.current,i=e*60,a=Math.hypot(P.x-F.x,P.y-F.y);R=a>.5?0:R+e;let o=70*Math.min(a/90,1);I||(o=0),o=o/Math.max(1,w)*E.h;let s=Math.min(Math.max((R-.25)*2,0),1),c=1/Math.max(.2,t);z[0]=B[0],z[1]=B[1],z[2]=B[2],z[3]=B[3],B[0]=P.x/Math.max(1,C)*E.w,B[1]=(1-P.y/Math.max(1,w))*E.h,B[2]=o,B[3]=1,L&&I&&(z[0]=B[0],z[1]=B[1],z[2]=B[2],z[3]=B[3],L=!1);let l=.8**i;V[0]=V[0]*l+(B[0]-z[0])*e*.8,V[1]=V[1]*l+(B[1]-z[1])*e*.8,F.x=P.x,F.y=P.y,[E,D]=[D,E],r.useProgram(_.paint.p);let u=_.paint.u;r.uniform1i(u.uPrev,M(0,D)),r.uniform1i(u.uLow,M(1,O)),r.uniform2f(u.uTexel,1/E.w,1/E.h),r.uniform4f(u.uFrom,z[0],z[1],z[2],z[3]),r.uniform4f(u.uTo,B[0],B[1],B[2],B[3]),r.uniform1f(u.uPush,22*n),r.uniform3f(u.uFade,(.96-s*.06)**i,(.92-s*.1)**(i*c),(.75-s*.1)**(i*c)),r.uniform2f(u.uVel,V[0],V[1]),j(E),r.useProgram(_.copy.p),r.uniform1i(_.copy.u.uTexture,M(0,E)),j(O),r.useProgram(_.blur.p);for(let e=0;e<2;e++)r.uniform1i(_.blur.u.uTexture,M(0,O)),r.uniform2f(_.blur.u.uDelta,1/O.w,0),j(k),r.uniform1i(_.blur.u.uTexture,M(0,k)),r.uniform2f(_.blur.u.uDelta,0,1/O.h),j(O)},U=document.createElement(`canvas`).getContext(`2d`),W=new Map,se=e=>{if(W.has(e))return W.get(e);U.clearRect(0,0,1,1),U.fillStyle=e,U.fillRect(0,0,1,1);let t=U.getImageData(0,0,1,1).data,n=[t[0]/255,t[1]/255,t[2]/255,t[3]/255];return W.set(e,n),n},ce=()=>{let{spill:e,outline:n,colors:i,aberration:o}=f.current;r.enable(r.BLEND),r.blendFunc(r.ONE,r.ONE_MINUS_SRC_ALPHA),r.bindFramebuffer(r.FRAMEBUFFER,null),r.viewport(0,0,t.width,t.height),r.clearColor(0,0,0,0),r.clear(r.COLOR_BUFFER_BIT);let s=_.display.u;r.useProgram(_.display.p),E?(r.uniform1i(s.uPaint,M(0,E)),r.uniform2f(s.uPaintTexel,1/E.w,1/E.h),O&&r.uniform1i(s.uLow,M(3,O))):r.uniform2f(s.uPaintTexel,4/Math.max(1,C),4/Math.max(1,w)),r.activeTexture(r.TEXTURE1),r.bindTexture(r.TEXTURE_2D,A),r.uniform1i(s.uMask,1),r.uniform2f(s.uMaskTexel,1/t.width,1/t.height),r.uniform1f(s.spill,e),r.uniform1f(s.uDisp,o/100*.2),r.uniform1f(s.uSeed,a?0:Math.random()*100),r.uniform1f(s.still,+!!a),r.uniform1f(s.uTime,a?2:(performance.now()-ue)/1e3);let c=se(n);r.uniform3f(s.outline,c[0]*c[3],c[1]*c[3],c[2]*c[3]);let l=i.map(ae);r.uniform3fv(s.c0,l[0]),r.uniform3fv(s.c1,l[1%l.length]),r.uniform3fv(s.c2,l[2%l.length]),r.uniform3fv(s.c3,l[3%l.length]),r.drawArrays(r.TRIANGLES,0,3),r.disable(r.BLEND)},G=0,K=performance.now(),q=!1,J=!1,Y=0,le=!1,X=-1,Z=!1,ue=performance.now(),de=e=>{let t=Math.min(.05,Math.max(1/240,(e-K)/1e3));if(K=e,!a){if(X>=0&&!Z){let t=(e-X)/2600;t<=1?(P.x=C*(.14+.72*t),P.y=w*(.5+Math.sin(t*Math.PI*2.5)*.12),I||(F.x=P.x,F.y=P.y,I=!0,L=!0),Y=e+3e3):(X=-2,I=!1)}e<Y&&oe(t)}ce(),J&&!a?G=requestAnimationFrame(de):q=!1},Q=(e=!1)=>{q||(J||e)&&(q=!0,K=performance.now(),G=requestAnimationFrame(de))},fe=new IntersectionObserver(([e])=>{J=e.isIntersecting,J&&X===-1&&!a&&(X=performance.now()),Q()},{threshold:.25});fe.observe(e);let pe=t=>{let n=e.getBoundingClientRect();P.x=t.clientX-n.left,P.y=t.clientY-n.top,I&&Z||(F.x=P.x,F.y=P.y,I=!0,L=!0),Z=!0,Y=performance.now()+3e3,Q()},me=()=>{Z=!1,I=!1};e.addEventListener(`pointermove`,pe),e.addEventListener(`pointerleave`,me);let $=0,he=new ResizeObserver(()=>{clearTimeout($),$=window.setTimeout(()=>{H(),Q(!0)},100)});return he.observe(e),H(),()=>{le=!0,cancelAnimationFrame(G),clearTimeout($),fe.disconnect(),he.disconnect(),e.removeEventListener(`pointermove`,pe),e.removeEventListener(`pointerleave`,me),S(),r.deleteTexture(A),r.deleteBuffer(y),r.deleteVertexArray(v),Object.values(_).forEach(e=>r.deleteProgram(e.p)),h.forEach(e=>r.deleteShader(e))}},[p,m]),(0,P.jsxs)(`div`,{ref:u,className:`relative h-full w-full touch-pan-y ${l}`,children:[(0,P.jsx)(`canvas`,{ref:d,"aria-hidden":`true`,className:`absolute inset-0 h-full w-full`}),(0,P.jsx)(`h2`,{className:`sr-only`,children:e.join(` `)})]})}export{k as a,_ as c,j as i,L as n,D as o,N as r,x as s,z as t};