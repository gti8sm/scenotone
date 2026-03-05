(() => {
  const state = window.SCENOTONE_PROMPTER;
  if (!state) return;

  const btnNext = document.getElementById('btnNext');
  const btnPlayPause = document.getElementById('btnPlayPause');
  const btnRepeat = document.getElementById('btnRepeat');
  const promptText = document.getElementById('promptText');
  const promptMeta = document.getElementById('promptMeta');
  const promptStatus = document.getElementById('promptStatus');

  const audio = new Audio();
  audio.preload = 'auto';

  const preloadAudio = new Audio();
  preloadAudio.preload = 'auto';

  let index = -1;
  let waitingForPlayer = false;
  let lastAudioUrl = '';
  let isPaused = false;
  let preloadedUrl = '';

  function setStatus(text, ok) {
    promptStatus.textContent = text;
    promptStatus.style.color = ok ? '#16a34a' : '#b91c1c';
  }

  function lineAt(i) {
    return (state.lines || [])[i] || null;
  }

  function isPlayerLine(line) {
    return Number(line.character_id) === Number(state.characterId);
  }

  function normalizeKey(s) {
    return (s || '')
      .toString()
      .trim()
      .toLowerCase();
  }

  function hashString(s) {
    const str = normalizeKey(s);
    let h = 2166136261;
    for (let i = 0; i < str.length; i++) {
      h ^= str.charCodeAt(i);
      h = Math.imul(h, 16777619);
    }
    return (h >>> 0);
  }

  function getVoiceForCharacter(name) {
    const map = state.voiceMap || {};
    const key = normalizeKey(name);
    if (key && map[key]) {
      return map[key];
    }

    const voices = [
      'Lea',
      'Celine',
      'Mathieu',
      'Remi',
      'Chantal'
    ];

    if (!key) {
      return voices[0];
    }

    const idx = hashString(key) % voices.length;
    return voices[idx];
  }

  function audioUrlForLine(line) {
    const voice = getVoiceForCharacter(line.character_name);
    return `${state.baseUrl}/audio/polly?play_id=${encodeURIComponent(state.playId)}&line_id=${encodeURIComponent(line.id)}&voice=${encodeURIComponent(voice)}`;
  }

  function findNextOtherLineUrl(fromIndex) {
    for (let i = fromIndex + 1; ; i++) {
      const ln = lineAt(i);
      if (!ln) return '';
      if (!isPlayerLine(ln)) {
        return audioUrlForLine(ln);
      }
    }
  }

  function preloadNextAudio(currentIndex) {
    const url = findNextOtherLineUrl(currentIndex);
    if (!url || url === preloadedUrl) {
      return;
    }

    preloadedUrl = url;
    preloadAudio.src = url;
    try {
      preloadAudio.load();
    } catch (e) {
    }
  }

  async function playOtherLine(line) {
    const url = audioUrlForLine(line);

    lastAudioUrl = url;

    if (preloadedUrl === url) {
      audio.src = preloadAudio.src;
    } else {
      audio.src = url;
    }

    setStatus('Lecture audio…', true);
    try {
      await audio.play();
    } catch (e) {
      setStatus('Erreur lecture audio (voir config Polly).', false);
    }
  }

  function showLine(line) {
    promptMeta.textContent = `${line.order_index} — ${line.character_name}`;
    promptText.textContent = line.line_text;
  }

  async function advance() {
    index++;
    const line = lineAt(index);

    if (!line) {
      setStatus('Fin.', true);
      waitingForPlayer = true;
      return;
    }

    showLine(line);

    if (isPlayerLine(line)) {
      waitingForPlayer = true;
      setStatus('À toi. (Puis appuie sur Suivant)', true);
      audio.pause();
      return;
    }

    waitingForPlayer = false;
    isPaused = false;
    if (btnPlayPause) {
      btnPlayPause.textContent = 'Pause';
    }

    await playOtherLine(line);
    preloadNextAudio(index);
  }

  function repeat() {
    if (!lastAudioUrl) return;
    audio.pause();
    audio.currentTime = 0;
    audio.src = lastAudioUrl;
    audio.play();
  }

  function togglePlayPause() {
    if (waitingForPlayer) {
      return;
    }

    if (!lastAudioUrl) {
      return;
    }

    if (audio.paused) {
      isPaused = false;
      if (btnPlayPause) btnPlayPause.textContent = 'Pause';
      audio.play();
    } else {
      isPaused = true;
      if (btnPlayPause) btnPlayPause.textContent = 'Reprendre';
      audio.pause();
    }
  }

  btnNext?.addEventListener('click', () => {
    if (waitingForPlayer) {
      waitingForPlayer = false;
    }
    advance();
  });

  btnRepeat?.addEventListener('click', repeat);
  btnPlayPause?.addEventListener('click', togglePlayPause);

  document.addEventListener('keydown', (e) => {
    if (e.code === 'Space') {
      e.preventDefault();
      btnNext?.click();
    }
  });

  audio.addEventListener('ended', () => {
    if (!waitingForPlayer && !isPaused) {
      advance();
    }
  });

  advance();
})();
