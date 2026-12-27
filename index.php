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
    })();
  <title>Free Credit Card Checker - Validate & Verify Card Numbers Instantly</title>
  <meta name="description" content="Our free credit card checker instantly validates card numbers using the Luhn algorithm. Check Visa, Mastercard, Amex & more. No registration required.">
  <meta name="keywords" content="credit card validator, CC number checker, Luhn algorithm checker, payment card verification, free card checker, test credit cards, card number validator, BIN checker, card security check, bulk checker, mrchecker, namso, cc checker live">
  
  <!-- Canonical & Social Meta -->
  <link rel="canonical" href="https://uncoder.eu.org/cc-checker">
  <meta property="og:title" content="Free Credit Card Checker - Validate & Verify Card Numbers Instantly">
  <meta property="og:description" content="Instantly check credit card validity with our free online checker. Supports all major card types with Luhn algorithm verification.">
  <meta property="og:image" content="https://uncoder.eu.org/assets/icons/apple-touch-icon.png">
  
  <!-- Robots -->
  <meta name="robots" content="index, follow">
  <meta name="googlebot" content="index, follow">
  
  <!-- Structured Data for Featured Snippets -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebApplication",
      "name": "Credit Card Checker",
      "url": "https://uncoder.eu.org/cc-checker",
      "description": "Free online tool to validate credit card numbers using the Luhn algorithm",
      "applicationCategory": "FinanceApplication",
      "operatingSystem": "Web Browser",
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
      },
      "creator": {
        "@type": "Person",
        "name": "OshekharO"
      }
    }
  </script>
  
  <!-- Standard Favicon -->
  <link rel="icon" href="../assets/icons/favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="../assets/icons/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/icons/favicon-16x16.png">
  <link rel="icon" type="image/svg+xml" href="../assets/icons/safari-pinned-tab.svg">

  <!-- Apple Touch Icon -->
  <link rel="apple-touch-icon" sizes="180x180" href="../assets/icons/apple-touch-icon.png">
  <link rel="apple-touch-icon" sizes="152x152" href="../assets/icons/apple-touch-icon-152x152.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <div class="container-main">
    <h1 class="page-title">Credit Card Checker</h1>
    
    <!-- Info Messages -->
    <div class="info" id="info-message"></div>
    
    <form method="post" action="api.php" role="form" id="form">
      <div class="box-body">
        <div class="box-content">
          <label for="cc" class="form-label badge bg-danger">Card Numbers</label>
          <textarea 
            class="form-control" 
            rows="8" 
            id="cc" 
            name="cc" 
            title="Format: card_number|MM|YY|CVV or card_number|MM|YYYY|CVV" 
            placeholder="5301272453912345|05|25|653&#10;4111111111111111|12|2026|123&#10;378282246310005|08|27|1234"
            required
            aria-describedby="format-help"
          ></textarea>
          <small id="format-help" class="format-help">
            Format: card_number|MM|YYYY|CVV (one per line)
          </small>
          
          <!-- Progress Bar -->
          <div class="progress-bar-container" id="progress-container" style="display: none;">
            <div class="progress-bar" id="progress-bar"></div>
          </div>
          
          <div class="button text-center mb-3 mt-3">
            <button type="submit" name="valid" class="btn btn-outline-success" id="start-btn">
              START
            </button>
            <button type="button" id="stop" class="btn btn-outline-danger" disabled>
              STOP
            </button>
          </div>
          
          <!-- Stats Summary -->
          <div class="stats-summary" id="stats-summary" style="display: none;">
            <div class="stat-item">
              <div class="stat-value" id="stat-total">0</div>
              <div class="stat-label">Total</div>
            </div>
            <div class="stat-item">
              <div class="stat-value" id="stat-processed">0</div>
              <div class="stat-label">Processed</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Live Results -->
      <div class="box-title">
        <h3 class="panel-title alert alert-primary">
          <span>Live</span>
          <span class="badge bg-success live" id="live-count">0</span>
        </h3>
      </div>
      <div class="box-body">
        <div class="box-content alert alert-success">
          <div class="panel-body success" id="success-panel"></div>
        </div>
      </div>

      <!-- Dead Results -->
      <div class="box-title">
        <h3 class="panel-title alert alert-primary">
          <span>Die</span>
          <span class="badge bg-danger die" id="die-count">0</span>
        </h3>
      </div>
      <div class="box-body">
        <div class="box-content alert alert-danger">
          <div class="panel-body danger" id="danger-panel"></div>
        </div>
      </div>

      <!-- Unknown Results -->
      <div class="box-title">
        <h3 class="panel-title alert alert-primary">
          <span>Unknown</span>
          <span class="badge bg-warning unknown" id="unknown-count">0</span>
        </h3>
      </div>
      <div class="box-body">
        <div class="box-content alert alert-warning">
          <div class="panel-body warning" id="warning-panel"></div>
        </div>
      </div>
    </form>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
  <script>
    /**
     * Credit Card Checker - Enhanced JavaScript
     * Features: Robust validation, card type detection, and improved UX
     */
    $(document).ready(function() {
      'use strict';

      // ============================================
      // DOM Element References (cached for performance)
      // ============================================
      const elements = {
        form: $('#form'),
        startBtn: $('#start-btn'),
        stopBtn: $('#stop'),
        ccInput: $('#cc'),
        liveCount: $('#live-count'),
        dieCount: $('#die-count'),
        unknownCount: $('#unknown-count'),
        successPanel: $('#success-panel'),
        dangerPanel: $('#danger-panel'),
        warningPanel: $('#warning-panel'),
        infoMessage: $('#info-message'),
        progressContainer: $('#progress-container'),
        progressBar: $('#progress-bar'),
        statsSummary: $('#stats-summary'),
        statTotal: $('#stat-total'),
        statProcessed: $('#stat-processed')
      };

      // ============================================
      // Application State
      // ============================================
      const state = {
        isProcessing: false,
        shouldStop: false,
        totalCards: 0,
        processedCards: 0
      };

      // ============================================
      // Card Type Definitions (Bank Algorithm Patterns)
      // Based on ISO/IEC 7812 standards
      // ============================================
      const CARD_TYPES = {
        // Mir must come before Mastercard because 2200-2204 would
        // also match the Mastercard 2-series range.
        mir: {
          name: 'Mir',
          patterns: [/^220[0-4]/],
          lengths: [16],
          cvvLength: 3
        },
        visa: {
          name: 'Visa',
          patterns: [/^4/],
          lengths: [13, 16, 19],
          cvvLength: 3
        },
        mastercard: {
          name: 'Mastercard',
          // 5-series: 51–55
          // 2-series: 222100–272099 (fixed regex)
          patterns: [/^5[1-5]/, /^2(?:2(?:2[1-9]|[3-9]\d)|[3-6]\d\d|7(?:[01]\d|20))/],
          lengths: [16],
          cvvLength: 3
        },
        amex: {
          name: 'Amex',
          patterns: [/^3[47]/],
          lengths: [15],
          cvvLength: 4
        },
        // Discover 622xxx must be tested before UnionPay's broad /^62/
        discover: {
          name: 'Discover',
          patterns: [
            /^6011/,
            /^65/,
            /^64[4-9]/,
            /^622(?:1(?:2[6-9]|[3-9]\d)|[2-8]\d\d|9(?:[01]\d|2[0-5]))/
          ],
          lengths: [16, 19],
          cvvLength: 3
        },
        diners: {
          name: 'Diners',
          patterns: [/^3(?:0[0-5]|[68])/],
          lengths: [14, 16, 19],
          cvvLength: 3
        },
        jcb: {
          name: 'JCB',
          patterns: [/^(?:2131|1800|35)/],
          lengths: [16, 17, 18, 19],
          cvvLength: 3
        },
        maestro: {
          name: 'Maestro',
          patterns: [/^(?:5018|5020|5038|5893|6304|6759|676[1-3])/],
          lengths: [12, 13, 14, 15, 16, 17, 18, 19],
          cvvLength: 3
        },
        troy: {
          name: 'Troy',
          patterns: [/^9792/],
          lengths: [16],
          cvvLength: 3
        },
        unionpay: {
          name: 'UnionPay',
          patterns: [/^62/],
          lengths: [16, 17, 18, 19],
          cvvLength: 3
        }
      };

      // ============================================
      // Validation Functions
      // ============================================

      /**
       * Validates card number using Luhn algorithm (ISO/IEC 7812-1)
       * @param {string} number - Card number (digits only)
       * @returns {boolean} - True if valid
       */
      function isValidLuhn(number) {
        if (!number || !/^\d+$/.test(number)) {
          return false;
        }

        const digits = number.split('').map(Number).reverse();
        let sum = 0;

        for (let i = 0; i < digits.length; i++) {
          let digit = digits[i];
          
          if (i % 2 === 1) {
            digit *= 2;
            if (digit > 9) {
              digit -= 9;
            }
          }
          
          sum += digit;
        }

        return sum % 10 === 0;
      }

      /**
       * Detects card type based on IIN/BIN ranges
       * @param {string} number - Card number
       * @returns {object|null} - Card type info or null
       */
      function detectCardType(number) {
        const cleanNumber = number.replace(/\D/g, '');
        
        for (const [key, cardType] of Object.entries(CARD_TYPES)) {
          for (const pattern of cardType.patterns) {
            if (pattern.test(cleanNumber)) {
              return { key, ...cardType };
            }
          }
        }
        
        return null;
      }

      /**
       * Validates card length based on card type
       * @param {string} number - Card number
       * @param {object} cardType - Card type info
       * @returns {boolean} - True if length is valid
       */
      function isValidLength(number, cardType) {
        const cleanNumber = number.replace(/\D/g, '');
        
        if (!cardType) {
          // Generic validation: 13-19 digits
          return cleanNumber.length >= 13 && cleanNumber.length <= 19;
        }
        
        return cardType.lengths.includes(cleanNumber.length);
      }

      /**
       * Validates CVV based on card type
       * @param {string} cvv - CVV code
       * @param {object} cardType - Card type info
       * @returns {boolean} - True if CVV is valid
       */
      function isValidCVV(cvv, cardType) {
        if (!/^\d+$/.test(cvv)) {
          return false;
        }
        
        const expectedLength = cardType ? cardType.cvvLength : 3;
        // Allow 3 or 4 digits for unknown card types
        if (!cardType) {
          return cvv.length === 3 || cvv.length === 4;
        }
        
        return cvv.length === expectedLength;
      }

      /**
       * Returns true when a CVV uses an obviously fake pattern:
       * all-same digit (000, 666, 999 …) or monotone sequential
       * ascending/descending (012, 123, 321, 987 …).
       * @param {string} cvv - CVV string (digits only)
       * @returns {boolean}
       */
      function isSuspiciousCVV(cvv) {
        if (!/^\d+$/.test(cvv)) return false;

        // All-same digit
        if (/^(\d)\1+$/.test(cvv)) return true;

        // Monotone sequential ascending or descending
        let asc = true, dsc = true;
        for (let i = 1; i < cvv.length; i++) {
          if (cvv.charCodeAt(i) - cvv.charCodeAt(i - 1) !== 1) asc = false;
          if (cvv.charCodeAt(i - 1) - cvv.charCodeAt(i) !== 1) dsc = false;
          if (!asc && !dsc) break;
        }
        return asc || dsc;
      }

      /**
       * Converts 2-digit year (YY) to 4-digit year (YYYY)
       * @param {string} year - Year string (2 or 4 digits)
       * @returns {number|null} - Full 4-digit year, or null if invalid
       */
      function convertToFullYear(year) {
        const yearStr = String(year).trim();
        
        // Validate that year contains only digits
        if (!/^\d+$/.test(yearStr)) {
          return null;
        }
        
        const yearNum = parseInt(yearStr, 10);
        
        // If already 4 digits, return as-is
        if (yearStr.length === 4) {
          return yearNum;
        }
        
        // For 2-digit year: add current century
        // Credit cards typically have expiry within 10 years, so 2000s is safe
        if (yearStr.length === 2) {
          return 2000 + yearNum;
        }
        
        // Invalid length (not 2 or 4 digits)
        return null;
      }

      /**
       * Validates expiry date
       * @param {string} month - Expiry month (MM)
       * @param {string} year - Expiry year (YY or YYYY)
       * @returns {object} - Validation result with status and message
       */
      function validateExpiry(month, year) {
        const monthNum = parseInt(month, 10);
        const yearNum = convertToFullYear(year);
        const now = new Date();
        const currentYear = now.getFullYear();
        const currentMonth = now.getMonth() + 1;

        if (isNaN(monthNum) || monthNum < 1 || monthNum > 12) {
          return { valid: false, message: 'Invalid month (01-12)' };
        }

        if (yearNum === null) {
          return { valid: false, message: 'Invalid year format (use YY or YYYY)' };
        }

        if (yearNum < currentYear) {
          return { valid: false, message: 'Card expired (year)' };
        }

        if (yearNum === currentYear && monthNum < currentMonth) {
          return { valid: false, message: 'Card expired (month)' };
        }

        // Cards typically valid for 3-5 years, flag suspicious if too far
        if (yearNum > currentYear + 10) {
          return { valid: false, message: 'Expiry year too far in future' };
        }

        return { valid: true, message: 'Valid' };
      }

      /**
       * Comprehensive card validation using bank algorithm standards
       * @param {string} cardData - Card data in format: number|MM|YY|CVV or number|MM|YYYY|CVV
       * @returns {object} - Validation result
       */
      function validateCard(cardData) {
        const result = {
          valid: false,
          cardNumber: '',
          cardType: null,
          errors: [],
          formatted: cardData
        };

        // Parse card data
        const parts = cardData.split('|');
        if (parts.length !== 4) {
          result.errors.push('Invalid format. Use: number|MM|YY|CVV or number|MM|YYYY|CVV');
          return result;
        }

        const [number, month, year, cvv] = parts.map(p => p.trim());
        const cleanNumber = number.replace(/\D/g, '');
        result.cardNumber = cleanNumber;

        // Detect card type
        result.cardType = detectCardType(cleanNumber);

        // Validate card number length
        if (!isValidLength(cleanNumber, result.cardType)) {
          const expectedLengths = result.cardType 
            ? result.cardType.lengths.join(', ')
            : '13-19';
          result.errors.push(`Invalid length (expected: ${expectedLengths} digits)`);
        }

        // Validate Luhn algorithm
        if (!isValidLuhn(cleanNumber)) {
          result.errors.push('Failed Luhn checksum');
        }

        // Validate expiry
        const expiryResult = validateExpiry(month, year);
        if (!expiryResult.valid) {
          result.errors.push(expiryResult.message);
        }

        // Validate CVV
        if (!isValidCVV(cvv, result.cardType)) {
          const expectedCvv = result.cardType ? result.cardType.cvvLength : '3-4';
          result.errors.push(`Invalid CVV (expected: ${expectedCvv} digits)`);
        } else if (isSuspiciousCVV(cvv)) {
          result.errors.push('Suspicious CVV pattern (all-same or sequential digits)');
        }

        result.valid = result.errors.length === 0;
        return result;
      }

      // ============================================
      // UI Helper Functions
      // ============================================

      /**
       * Updates counter with animation
       * @param {jQuery} $element - Counter element
       * @param {number} value - Value to add
       */
      function updateCounter($element, value) {
        const currentVal = parseInt($element.text(), 10) || 0;
        const newVal = currentVal + value;
        $element.text(newVal);
        
        // Add pulse animation
        $element.css('transform', 'scale(1.2)');
        setTimeout(() => $element.css('transform', 'scale(1)'), 200);
      }

      /**
       * Displays a message in the specified panel
       * @param {string} panelId - Panel element ID
       * @param {string} message - HTML message to display
       */
      function displayMessage(panelId, message) {
        const $panel = $(panelId);
        $panel.prepend(message);
        
        // Scroll to top of panel
        $panel.scrollTop(0);
      }

      /**
       * Shows info message
       * @param {string} message - Message text
       * @param {string} type - Message type (info, error, success)
       */
      function showInfo(message, type = 'info') {
        const colors = {
          info: 'var(--accent-info)',
          error: 'var(--accent-danger)',
          success: 'var(--accent-success)'
        };
        
        elements.infoMessage
          .html(message)
          .css('border-color', colors[type])
          .show();
        
        setTimeout(() => elements.infoMessage.fadeOut(300), 5000);
      }

      /**
       * Updates progress bar
       * @param {number} current - Current progress
       * @param {number} total - Total items
       */
      function updateProgress(current, total) {
        const percentage = Math.round((current / total) * 100);
        elements.progressBar.css('width', `${percentage}%`);
        elements.statProcessed.text(current);
      }

      /**
       * Creates result HTML with card type badge
       * @param {string} status - Status (Live, Die, Invalid)
       * @param {string} data - Card data
       * @param {object} cardType - Card type info
       * @param {string} message - Additional message
       * @returns {string} - HTML string
       */
      function createResultHTML(status, data, cardType, message) {
        const colors = {
          'Live': '#10b981',
          'Die': '#ef4444',
          'Invalid': '#ef4444',
          'Unknown': '#f59e0b',
          'Error': '#ef4444'
        };
        
        const color = colors[status] || '#a0a3b1';
        const cardBadge = cardType 
          ? `<span class="card-type-badge">${cardType.name}</span>` 
          : '';
        
        return `<div>
          <b style="color:${color};">${status}</b>${cardBadge} | ${data}${message ? ` | ${message}` : ''}
        </div>`;
      }

      // ============================================
      // Processing Functions
      // ============================================

      /**
       * Processes a single credit card
       * @param {string} cc - Card data string
       */
      async function processCC(cc) {
        try {
          // Client-side validation first
          const validation = validateCard(cc);
          
          if (!validation.valid) {
            const errorMsg = validation.errors.join(', ');
            const cardType = validation.cardType;
            displayMessage('#danger-panel', createResultHTML('Invalid', cc, cardType, errorMsg));
            updateCounter(elements.dieCount, 1);
            return;
          }

          // Send to server for additional validation.
          // api.php sends Content-Type: application/json, so jQuery
          // automatically parses the response into a plain object.
          // Do NOT call JSON.parse() again — that would throw.
          const jsonResponse = await $.post(elements.form.attr('action'), { data: cc });
          
          switch (jsonResponse.error) {
            case 1:
              displayMessage('#success-panel', jsonResponse.msg);
              updateCounter(elements.liveCount, 1);
              break;
            case 2:
              displayMessage('#danger-panel', jsonResponse.msg);
              updateCounter(elements.dieCount, 1);
              break;
            case 3:
              displayMessage('#warning-panel', jsonResponse.msg);
              updateCounter(elements.unknownCount, 1);
              break;
            case 4:
              showInfo(jsonResponse.msg, 'info');
              break;
            default:
              displayMessage('#warning-panel', createResultHTML('Unknown', cc, validation.cardType, 'Unexpected response'));
              updateCounter(elements.unknownCount, 1);
          }
        } catch (error) {
          console.error('Error processing CC:', error);
          displayMessage('#warning-panel', createResultHTML('Error', cc, null, 'Processing failed'));
          updateCounter(elements.unknownCount, 1);
        }
      }

      /**
       * Processes all credit cards in the list
       * @param {Array} ccList - Array of card data strings
       */
      async function processAllCC(ccList) {
        state.totalCards = ccList.length;
        state.processedCards = 0;
        
        elements.statTotal.text(state.totalCards);
        elements.statsSummary.show();
        elements.progressContainer.show();
        
        for (const cc of ccList) {
          if (state.shouldStop) {
            showInfo('Processing stopped by user', 'info');
            break;
          }
          
          await processCC(cc.trim());
          state.processedCards++;
          updateProgress(state.processedCards, state.totalCards);
          
          // Small delay between requests to prevent rate limiting
          await new Promise(resolve => setTimeout(resolve, 100));
        }
        
        finishProcessing();
      }

      /**
       * Starts the processing state
       */
      function startProcessing() {
        state.isProcessing = true;
        state.shouldStop = false;
        
        elements.startBtn.prop('disabled', true).html('Processing...');
        elements.stopBtn.prop('disabled', false);
        elements.ccInput.prop('disabled', true);
        elements.progressBar.css('width', '0%');
      }

      /**
       * Finishes the processing state
       */
      function finishProcessing() {
        state.isProcessing = false;
        
        elements.startBtn.prop('disabled', false).html('START');
        elements.stopBtn.prop('disabled', true);
        elements.ccInput.prop('disabled', false).val('');
        
        const liveCount = parseInt(elements.liveCount.text(), 10) || 0;
        const dieCount = parseInt(elements.dieCount.text(), 10) || 0;
        const unknownCount = parseInt(elements.unknownCount.text(), 10) || 0;
        
        showInfo(`Completed! Live: ${liveCount} | Die: ${dieCount} | Unknown: ${unknownCount}`, 'success');
      }

      /**
       * Resets all counters and panels
       */
      function resetCounters() {
        elements.liveCount.text('0');
        elements.dieCount.text('0');
        elements.unknownCount.text('0');
        elements.successPanel.empty();
        elements.dangerPanel.empty();
        elements.warningPanel.empty();
        elements.statTotal.text('0');
        elements.statProcessed.text('0');
      }

      // ============================================
      // Event Handlers
      // ============================================

      elements.form.on('submit', function(e) {
        e.preventDefault();
        
        if (state.isProcessing) return;

        const ccList = elements.ccInput.val()
          .split('\n')
          .map(cc => cc.trim())
          .filter(cc => cc !== '');

        if (ccList.length === 0) {
          showInfo('Please enter at least one card number', 'error');
          return;
        }

        resetCounters();
        startProcessing();
        processAllCC(ccList);
      });

      elements.stopBtn.on('click', function() {
        state.shouldStop = true;
        $(this).prop('disabled', true).html('Stopping...');
      });

      // Reset stop button text when re-enabled
      elements.stopBtn.on('focus', function() {
        if (!$(this).prop('disabled')) {
          $(this).html('STOP');
        }
      });

    });
  </script>
</body>
</html>
