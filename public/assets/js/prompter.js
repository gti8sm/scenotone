(() => {
  const state = window.SCENOTONE_PROMPTER;
  if (!state) return;

  const btnNext = document.getElementById('btnNext');
  const btnRepeat = document.getElementById('btnRepeat');
  const promptText = document.getElementById('promptText');
  const promptMeta = document.getElementById('promptMeta');
  const promptStatus = document.getElementById('promptStatus');

  const audio = new Audio();
  audio.preload = 'auto';

  let index = -1;
  let waitingForPlayer = false;
  let lastAudioUrl = '';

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

  function getVoiceForCharacter(name) {
    return 'Lea';
  }

  async function playOtherLine(line) {
    const voice = getVoiceForCharacter(line.character_name);
    const url = `${state.baseUrl}/audio/polly?play_id=${encodeURIComponent(state.playId)}&line_id=${encodeURIComponent(line.id)}&voice=${encodeURIComponent(voice)}`;

    lastAudioUrl = url;
    audio.src = url;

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
    await playOtherLine(line);
  }

  function repeat() {
    if (!lastAudioUrl) return;
    audio.pause();
    audio.currentTime = 0;
    audio.src = lastAudioUrl;
    audio.play();
  }

  btnNext?.addEventListener('click', () => {
    if (waitingForPlayer) {
      waitingForPlayer = false;
    }
    advance();
  });

  btnRepeat?.addEventListener('click', repeat);

  document.addEventListener('keydown', (e) => {
    if (e.code === 'Space') {
      e.preventDefault();
      btnNext?.click();
    }
  });

  audio.addEventListener('ended', () => {
    if (!waitingForPlayer) {
      advance();
    }
  });

  advance();
})();
