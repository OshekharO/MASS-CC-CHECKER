# Little Rhythm

A small, browser-based drum machine. Build a loop on the 16-step grid and play it with synthesized drum sounds.

## Features

- Four synthesized sounds: kick, snare, closed hi-hat, and clap
- Play, pause, and stop controls with a moving playhead
- Adjustable tempo (70–160 BPM) and master volume
- Clear the pattern or generate a random beat
- Responsive layout for desktop and mobile
- Audio is generated in your browser using the Web Audio API

## Run locally

Serve the project directory with PHP:

```sh
php -S localhost:8000
```

Then open <http://localhost:8000> in a modern browser. Audio starts after pressing Play, in keeping with browser audio policies.
