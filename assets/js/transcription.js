(function () {
  'use strict';

  const audio = document.getElementById('audio-element');
  const scrubber = document.getElementById('audio-scrubber');
  const timeDisplay = document.getElementById('current-time');
  const totalDisplay = document.getElementById('total-duration');
  const playBtn = document.getElementById('play-pause-btn');
  const playIcon = document.getElementById('play-icon');
  const playLabel = document.getElementById('play-label');
  const volumeSlider = document.getElementById('audio-volume');
  const editor = document.getElementById('transcription-editor');
  const wordCount = document.getElementById('word-count');
  const charCount = document.getElementById('char-count');

  function fmt(sec) {
    if (!Number.isFinite(sec) || sec < 0) return '00:00';
    const whole = Math.floor(sec);
    const m = String(Math.floor(whole / 60)).padStart(2, '0');
    const s = String(whole % 60).padStart(2, '0');
    return m + ':' + s;
  }

  if (audio) {
    audio.addEventListener('loadedmetadata', function () {
      if (scrubber && Number.isFinite(audio.duration)) {
        scrubber.max = String(audio.duration);
      }
      if (totalDisplay) {
        totalDisplay.textContent = fmt(audio.duration);
      }
    });

    audio.addEventListener('timeupdate', function () {
      if (scrubber) scrubber.value = String(audio.currentTime);
      if (timeDisplay) timeDisplay.textContent = fmt(audio.currentTime);
    });

    audio.addEventListener('play', function () {
      if (playIcon) playIcon.textContent = 'pause';
      if (playLabel) playLabel.textContent = 'Pause';
    });

    audio.addEventListener('pause', function () {
      if (playIcon) playIcon.textContent = 'play_arrow';
      if (playLabel) playLabel.textContent = audio.currentTime > 0 && !audio.ended ? 'Resume' : 'Play';
    });

    if (playBtn) {
      playBtn.addEventListener('click', function () {
        if (audio.paused) {
          audio.play().catch(function () {});
        } else {
          audio.pause();
        }
      });
    }

    if (scrubber) {
      scrubber.addEventListener('input', function () {
        const targetTime = Number(scrubber.value);
        if (Number.isFinite(targetTime)) {
          audio.currentTime = targetTime;
          if (timeDisplay) timeDisplay.textContent = fmt(targetTime);
        }
      });
    }

    const rewindBtn = document.getElementById('rewind-btn');
    if (rewindBtn) {
      rewindBtn.addEventListener('click', function () {
        audio.currentTime = Math.max(0, audio.currentTime - 10);
      });
    }

    const forwardBtn = document.getElementById('forward-btn');
    if (forwardBtn) {
      forwardBtn.addEventListener('click', function () {
        const maxDur = Number.isFinite(audio.duration) ? audio.duration : audio.currentTime + 10;
        audio.currentTime = Math.min(maxDur, audio.currentTime + 10);
      });
    }

    if (volumeSlider) {
      volumeSlider.addEventListener('input', function () {
        audio.volume = Number(volumeSlider.value);
      });
    }

    const speedButtons = document.querySelectorAll('.speed-btn');
    speedButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        const rate = Number(btn.dataset.speed || '1');
        audio.playbackRate = rate;
        speedButtons.forEach(function (b) {
          b.className = 'speed-btn px-2.5 py-1 rounded border border-outline-strong text-on-surface font-mono text-mono-sm hover:bg-primary-soft';
        });
        btn.className = 'speed-btn px-2.5 py-1 rounded border-2 border-primary bg-primary-soft text-primary font-mono text-mono-sm font-semibold';
      });
    });
  }

  if (editor) {
    editor.addEventListener('input', function () {
      const text = editor.value;
      const trimmed = text.trim();
      const words = trimmed ? trimmed.split(/\s+/).length : 0;
      const chars = Array.from(text).length;
      if (wordCount) wordCount.textContent = words + (words === 1 ? ' word' : ' words');
      if (charCount) charCount.textContent = chars + ' chars';
    });
  }
})();
