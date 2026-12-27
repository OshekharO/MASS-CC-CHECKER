<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10110f">
  <meta name="description" content="A tiny browser-based drum machine. Make a beat, press play, and make it yours.">
  <title>Little Rhythm — Drum Machine</title>
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <main class="machine">
    <header class="topbar">
      <a class="wordmark" href="#" aria-label="Little Rhythm home"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>little rhythm<span class="wordmark-period">.</span></a>
      <span class="top-note"><span class="live-dot"></span> YOUR PERSONAL BEAT LAB</span>
    </header>

    <section class="intro" aria-labelledby="page-title">
      <div>
        <p class="eyebrow">A POCKET-SIZED GROOVEBOX</p>
        <h1 id="page-title">Make a little <span>noise.</span></h1>
        <p class="intro-copy">Tap the grid. Find your rhythm. It’s all yours.</p>
      </div>
      <div class="step-count" aria-label="16 step sequencer"><span>16</span><small>STEP<br>SEQUENCER</small></div>
    </section>

    <section class="test-card-validator" aria-labelledby="validator-title">
      <div>
        <p class="eyebrow">SAFE TESTING TOOL</p>
        <h2 id="validator-title">Synthetic card Luhn validator</h2>
        <p>Checks public test numbers only. It never performs a payment or verifies real cards.</p>
      </div>
      <form id="card-validator" class="validator-form" novalidate>
        <label for="card-number">Test number</label>
        <div class="validator-row">
          <input id="card-number" name="number" type="text" inputmode="numeric" autocomplete="off" placeholder="4242 4242 4242 4242" maxlength="23">
          <button type="submit">VALIDATE</button>
        </div>
        <p id="validator-result" role="status" aria-live="polite"></p>
      </form>
    </section>

    <section class="studio" aria-label="Drum machine">
      <div class="studio-head">
        <div class="kit-name"><span class="kit-icon" aria-hidden="true">◉</span><div><span class="micro-label">NOW PLAYING</span><strong>THE BEDROOM KIT</strong></div></div>
        <div class="transport">
          <button class="transport-button play-button" id="play" type="button" aria-label="Play"><span class="play-icon" aria-hidden="true"></span><span id="play-label">PLAY</span></button>
          <button class="transport-button stop-button" id="stop" type="button" aria-label="Stop" disabled><span class="stop-icon" aria-hidden="true"></span>STOP</button>
        </div>
      </div>

      <div class="sequencer">
        <div class="grid-header">
          <span class="instrument-heading">INSTRUMENT</span>
          <div class="step-numbers" aria-hidden="true">
            <span>1</span><span></span><span></span><span></span>
            <span>5</span><span></span><span></span><span></span>
            <span>9</span><span></span><span></span><span></span>
            <span>13</span><span></span><span></span><span></span>
          </div>
        </div>
        <div class="instrument-row" data-instrument="kick">
          <div class="instrument-label"><span class="sound-icon kick-icon" aria-hidden="true">●</span><span><strong>KICK</strong><small>LOW END</small></span></div>
          <div class="steps" role="group" aria-label="Kick drum steps"></div>
        </div>
        <div class="instrument-row" data-instrument="snare">
          <div class="instrument-label"><span class="sound-icon snare-icon" aria-hidden="true">▰</span><span><strong>SNARE</strong><small>BACKBEAT</small></span></div>
          <div class="steps" role="group" aria-label="Snare drum steps"></div>
        </div>
        <div class="instrument-row" data-instrument="hat">
          <div class="instrument-label"><span class="sound-icon hat-icon" aria-hidden="true">⌁</span><span><strong>CLOSED HAT</strong><small>THE TICK</small></span></div>
          <div class="steps" role="group" aria-label="Closed hi-hat steps"></div>
        </div>
        <div class="instrument-row" data-instrument="clap">
          <div class="instrument-label"><span class="sound-icon clap-icon" aria-hidden="true">✳</span><span><strong>CLAP</strong><small>EXTRA SAUCE</small></span></div>
          <div class="steps" role="group" aria-label="Clap steps"></div>
        </div>
      </div>

      <div class="studio-foot">
        <p><span class="hint-dot"></span> CLICK ANY SQUARE TO BUILD YOUR BEAT</p>
        <button class="text-button" id="clear" type="button">CLEAR ALL <span aria-hidden="true">↺</span></button>
      </div>
    </section>

    <section class="controls" aria-label="Beat controls">
      <div class="tempo-control">
        <div class="control-title"><span>TEMPO</span><span class="tempo-readout"><output id="tempo-value">110</output><small> BPM</small></span></div>
        <input id="tempo" type="range" min="70" max="160" value="110" aria-label="Tempo in beats per minute">
        <div class="range-ends"><span>70</span><span>160</span></div>
      </div>
      <div class="volume-control">
        <div class="control-title"><label for="volume">MASTER VOLUME</label><span class="volume-value" id="volume-value">75%</span></div>
        <input id="volume" type="range" min="0" max="100" value="75" aria-label="Master volume">
        <div class="range-ends"><span>QUIET</span><span>LOUD</span></div>
      </div>
      <button class="surprise-button" id="surprise" type="button"><span aria-hidden="true">✳</span><span><strong>SURPRISE ME</strong><small>MAKE A RANDOM BEAT</small></span><span class="surprise-arrow" aria-hidden="true">↗</span></button>
    </section>

    <footer><span>MADE FOR THE LOVE OF A GOOD BEAT.</span><span>NO RULES. JUST RHYTHM <span class="footer-heart" aria-hidden="true">♥</span></span></footer>
  </main>

  <script>
    (() => {
      const instruments = ["kick", "snare", "hat", "clap"];
      const pattern = {
        kick:  [true, false, false, false, true, false, false, false, true, false, false, false, true, false, false, false],
        snare: [false, false, false, false, true, false, false, false, false, false, false, false, true, false, false, false],
        hat:   [true, false, true, false, true, false, true, false, true, false, true, false, true, false, true, false],
        clap:  [false, false, false, false, false, false, false, false, true, false, false, false, false, false, false, false]
      };
      const rows = new Map();
      let audio;
      let master;
      let playing = false;
      let paused = false;
      let currentStep = 0;
      let nextNoteTime = 0;
      let scheduler;
      let playbackId = 0;

      for (const instrument of instruments) {
        const row = document.querySelector(`[data-instrument="${instrument}"] .steps`);
        rows.set(instrument, row);
        pattern[instrument].forEach((active, step) => {
          const button = document.createElement("button");
          button.type = "button";
          button.className = `step${step % 4 === 0 ? " beat-start" : ""}`;
          button.dataset.step = String(step);
          button.setAttribute("aria-label", `${instrument} step ${step + 1}`);
          button.setAttribute("aria-pressed", String(active));
          button.classList.toggle("is-on", active);
          button.addEventListener("click", () => {
            pattern[instrument][step] = !pattern[instrument][step];
            button.classList.toggle("is-on", pattern[instrument][step]);
            button.setAttribute("aria-pressed", String(pattern[instrument][step]));
            if (pattern[instrument][step]) {
              ensureAudio()
                .then(() => playSound(instrument, audio.currentTime))
                .catch(error => console.error(error));
            }
          });
          row.append(button);
        });
      }

      function ensureAudio() {
        if (!audio) {
          const AudioContext = window.AudioContext || window.webkitAudioContext;
          if (!AudioContext) throw new Error("This browser does not support the Web Audio API.");
          audio = new AudioContext();
          master = audio.createGain();
          master.gain.value = Number(document.querySelector("#volume").value) / 100;
          master.connect(audio.destination);
        }
        if (audio.state === "suspended") return audio.resume();
        return Promise.resolve();
      }

      function noiseBuffer(duration) {
        const buffer = audio.createBuffer(1, Math.ceil(audio.sampleRate * duration), audio.sampleRate);
        const data = buffer.getChannelData(0);
        for (let i = 0; i < data.length; i++) data[i] = Math.random() * 2 - 1;
        return buffer;
      }

      function playSound(instrument, time) {
        if (!audio || !master) return;
        if (instrument === "kick") {
          const oscillator = audio.createOscillator();
          const gain = audio.createGain();
          oscillator.type = "sine";
          oscillator.frequency.setValueAtTime(150, time);
          oscillator.frequency.exponentialRampToValueAtTime(42, time + 0.14);
          gain.gain.setValueAtTime(0.9, time);
          gain.gain.exponentialRampToValueAtTime(0.001, time + 0.38);
          oscillator.connect(gain).connect(master);
          oscillator.start(time);
          oscillator.stop(time + 0.4);
          return;
        }

        const source = audio.createBufferSource();
        const filter = audio.createBiquadFilter();
        const gain = audio.createGain();
        if (instrument === "hat") {
          source.buffer = noiseBuffer(0.07);
          filter.type = "highpass";
          filter.frequency.value = 7200;
          gain.gain.setValueAtTime(0.32, time);
          gain.gain.exponentialRampToValueAtTime(0.001, time + 0.055);
          source.connect(filter).connect(gain).connect(master);
          source.start(time);
        } else {
          source.buffer = noiseBuffer(instrument === "clap" ? 0.22 : 0.2);
          filter.type = "highpass";
          filter.frequency.value = instrument === "clap" ? 1100 : 1500;
          if (instrument === "clap") {
            gain.gain.setValueAtTime(0.65, time);
            gain.gain.exponentialRampToValueAtTime(0.001, time + 0.22);
          } else {
            gain.gain.setValueAtTime(0.001, time);
            gain.gain.linearRampToValueAtTime(0.48, time + 0.004);
            gain.gain.exponentialRampToValueAtTime(0.001, time + 0.19);
          }
          source.connect(filter).connect(gain).connect(master);
          source.start(time);
        }
      }

      function scheduleStep(step, time, id) {
        for (const instrument of instruments) {
          if (pattern[instrument][step]) playSound(instrument, time);
        }
        const delay = Math.max(0, (time - audio.currentTime) * 1000);
        window.setTimeout(() => {
          if (playing && id === playbackId) {
            document.querySelectorAll(".step.is-current").forEach(button => button.classList.remove("is-current"));
            for (const row of rows.values()) row.children[step].classList.add("is-current");
          }
        }, delay);
      }

      function schedulerTick(id) {
        while (nextNoteTime < audio.currentTime + 0.1) {
          scheduleStep(currentStep, nextNoteTime, id);
          nextNoteTime += 60 / Number(document.querySelector("#tempo").value) / 4;
          currentStep = (currentStep + 1) % 16;
        }
      }

      const playButton = document.querySelector("#play");
      const stopButton = document.querySelector("#stop");
      function stop() {
        if (!playing && !paused) return;
        playing = false;
        paused = false;
        playbackId++;
        window.clearInterval(scheduler);
        currentStep = 0;
        document.querySelectorAll(".step.is-current").forEach(button => button.classList.remove("is-current"));
        playButton.classList.remove("is-playing");
        playButton.setAttribute("aria-label", "Play");
        document.querySelector("#play-label").textContent = "PLAY";
        stopButton.disabled = true;
      }

      function pause() {
        if (!playing) return;
        playing = false;
        paused = true;
        playbackId++;
        window.clearInterval(scheduler);
        document.querySelectorAll(".step.is-current").forEach(button => button.classList.remove("is-current"));
        playButton.classList.remove("is-playing");
        playButton.setAttribute("aria-label", "Resume");
        document.querySelector("#play-label").textContent = "RESUME";
      }

      playButton.addEventListener("click", async () => {
        if (playing) {
          pause();
          return;
        }
        try {
          await ensureAudio();
          playing = true;
          paused = false;
          const id = ++playbackId;
          nextNoteTime = audio.currentTime + 0.05;
          schedulerTick(id);
          scheduler = window.setInterval(() => schedulerTick(id), 25);
          playButton.classList.add("is-playing");
          playButton.setAttribute("aria-label", "Pause");
          document.querySelector("#play-label").textContent = "PAUSE";
          stopButton.disabled = false;
        } catch (error) {
          console.error(error);
          document.querySelector("#play-label").textContent = "AUDIO ERROR";
        }
      });
      stopButton.addEventListener("click", stop);

      const tempo = document.querySelector("#tempo");
      tempo.addEventListener("input", () => {
        document.querySelector("#tempo-value").value = tempo.value;
        document.querySelector("#tempo-value").textContent = tempo.value;
      });

      const volume = document.querySelector("#volume");
      volume.addEventListener("input", () => {
        const value = Number(volume.value);
        document.querySelector("#volume-value").textContent = `${value}%`;
        if (master && audio) master.gain.setTargetAtTime(value / 100, audio.currentTime, 0.015);
      });

      document.querySelector("#clear").addEventListener("click", () => {
        for (const instrument of instruments) {
          pattern[instrument].fill(false);
          for (const button of rows.get(instrument).children) {
            button.classList.remove("is-on");
            button.setAttribute("aria-pressed", "false");
          }
        }
      });

      document.querySelector("#surprise").addEventListener("click", () => {
        for (const instrument of instruments) {
          pattern[instrument] = pattern[instrument].map(() => Math.random() < (instrument === "hat" ? 0.62 : instrument === "kick" ? 0.24 : 0.15));
          pattern[instrument].forEach((active, step) => {
            const button = rows.get(instrument).children[step];
            button.classList.toggle("is-on", active);
            button.setAttribute("aria-pressed", String(active));
          });
        }
      });

      window.addEventListener("pagehide", stop);

      const validatorForm = document.querySelector("#card-validator");
      validatorForm.addEventListener("submit", async event => {
        event.preventDefault();
        const input = document.querySelector("#card-number");
        const result = document.querySelector("#validator-result");
        const body = new URLSearchParams({ number: input.value });

        result.className = "";
        result.textContent = "Checking...";

        try {
          const response = await fetch("api.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body
          });
          const data = await response.json();
          if (!response.ok) {
            result.className = "is-error";
            result.textContent = data.error || "Invalid test number.";
            return;
          }
          if (data.syntheticTestNumber) {
            result.className = "is-valid";
            result.textContent = "Valid synthetic test number: passes Luhn.";
          } else if (data.luhnValid) {
            result.className = "is-error";
            result.textContent = "Passes Luhn, but this is not an approved synthetic test number.";
          } else {
            result.className = "is-error";
            result.textContent = "Invalid: does not pass Luhn.";
          }
        } catch (error) {
          result.className = "is-error";
          result.textContent = "Could not run the validator.";
        }
      });
    })();
  </script>
</body>
</html>
