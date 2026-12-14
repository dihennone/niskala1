let audio;
let bisu = localStorage.getItem('bisu') === '1';

function pop() {
  if (bisu) return;
  audio = audio || new AudioContext();
  const t = audio.currentTime;
  const nada = audio.createOscillator();
  const volume = audio.createGain();
  nada.frequency.setValueAtTime(320, t);
  nada.frequency.exponentialRampToValueAtTime(760, t + 0.08);
  volume.gain.setValueAtTime(0.25, t);
  volume.gain.exponentialRampToValueAtTime(0.001, t + 0.12);
  nada.connect(volume).connect(audio.destination);
  nada.start(t);
  nada.stop(t + 0.12);
}

const tombolSuara = document.createElement('button');
tombolSuara.id = 'suara';
tombolSuara.type = 'button';
const label = () => tombolSuara.textContent = bisu ? 'Suara: mati' : 'Suara: hidup';
label();
tombolSuara.onclick = () => {
  bisu = !bisu;
  localStorage.setItem('bisu', bisu ? '1' : '0');
  label();
  pop();
};
document.body.appendChild(tombolSuara);

document.querySelectorAll('.ikon button').forEach(b => b.addEventListener('click', pop));
document.querySelectorAll('a').forEach(a => a.addEventListener('click', e => {
  e.preventDefault();
  pop();
  setTimeout(() => location.href = a.href, 150);
}));
document.querySelectorAll('form').forEach(f => f.addEventListener('submit', e => {
  e.preventDefault();
  pop();
  setTimeout(() => f.submit(), 150);
}));
