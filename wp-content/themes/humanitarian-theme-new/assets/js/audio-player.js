/**
 * Audio Player - AWS Polly with Web Speech API Fallback
 *
 * Tries AWS Polly first for high-quality TTS.
 * Falls back to browser's built-in Web Speech API when Polly is unavailable.
 *
 * @package HumanitarianBlog
 * @since 1.1.0
 */

(function() {
    'use strict';

    // Web Speech API state
    let synth = window.speechSynthesis;
    let utterance = null;
    let isPlaying = false;
    let isPaused = false;
    let currentRate = 1;
    let resumeInterval = null;
    let chunks = [];
    let currentChunkIndex = 0;

    // Polly state
    let pollyEnabled = false;
    let pollyAudio = null;

    document.addEventListener('DOMContentLoaded', function() {
        checkPollyStatus();
        initAudioPlayer();
    });

    /**
     * Check if AWS Polly is available
     */
    function checkPollyStatus() {
        if (typeof humanitarianAjax === 'undefined') return;

        var formData = new URLSearchParams();
        formData.append('action', 'polly_status');
        formData.append('nonce', humanitarianAjax.nonce);

        fetch(humanitarianAjax.ajaxurl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success && data.data.enabled) {
                pollyEnabled = true;
                console.log('AWS Polly: enabled');
            } else {
                console.log('AWS Polly: not configured, using browser TTS');
            }
        })
        .catch(function() {
            console.log('AWS Polly: check failed, using browser TTS');
        });
    }

    /**
     * Initialize audio player
     */
    function initAudioPlayer() {
        // New action button (content-single.php)
        var voiceBtn = document.getElementById('action-voice-btn');
        if (voiceBtn) {
            voiceBtn.addEventListener('click', toggleAudio);
        }

        // Legacy buttons
        var listenButton = document.getElementById('listen-button');
        var listenButtonHero = document.getElementById('listen-button-hero');

        if (listenButton) {
            listenButton.addEventListener('click', toggleAudio);
        }
        if (listenButtonHero) {
            listenButtonHero.addEventListener('click', toggleAudio);
        }

        // Voice player controls
        var playPauseBtn = document.getElementById('voice-play-pause');
        if (playPauseBtn) {
            playPauseBtn.addEventListener('click', togglePlayPause);
        }

        var stopBtn = document.getElementById('voice-stop');
        if (stopBtn) {
            stopBtn.addEventListener('click', stopAudio);
        }

        // Legacy audio controls
        document.addEventListener('click', function(e) {
            if (e.target.closest('#audio-play-pause')) {
                togglePlayPause();
            }
            if (e.target.closest('#audio-stop')) {
                stopAudio();
            }
        });

        // Speed change
        var speedSelect = document.getElementById('voice-speed') || document.getElementById('audio-speed');
        if (speedSelect) {
            speedSelect.addEventListener('change', function() {
                currentRate = parseFloat(this.value);
                if (pollyEnabled && pollyAudio) {
                    pollyAudio.playbackRate = currentRate;
                } else if (isPlaying && !isPaused) {
                    restartWithNewRate();
                }
            });
        }
    }

    /**
     * Toggle audio on/off
     */
    function toggleAudio() {
        if (isPlaying) {
            stopAudio();
        } else {
            startAudio();
        }
    }

    /**
     * Get clean text from article
     */
    function getArticleText() {
        var articleContent = document.querySelector('.article-content') ||
                            document.querySelector('.entry-content') ||
                            document.querySelector('.post-content');

        if (!articleContent) {
            return null;
        }

        var clone = articleContent.cloneNode(true);

        // Remove unwanted elements
        var unwanted = clone.querySelectorAll('script, style, noscript, iframe, .share-buttons, .related-articles, .comments, nav, .navigation');
        unwanted.forEach(function(el) { el.remove(); });

        var text = clone.innerText || clone.textContent;

        text = text
            .replace(/\s+/g, ' ')
            .replace(/\n+/g, '. ')
            .replace(/\.+/g, '.')
            .replace(/\s+\./g, '.')
            .replace(/\.\s*\./g, '.')
            .trim();

        return text;
    }

    /**
     * Start audio - tries Polly first, falls back to Web Speech
     */
    function startAudio() {
        var text = getArticleText();

        if (!text) {
            showNotification('Could not find article content');
            return;
        }

        isPlaying = true;
        isPaused = false;
        updateVoiceButton(true);
        showVoicePlayer();

        if (pollyEnabled) {
            startPollyAudio(text);
        } else {
            startWebSpeech(text);
        }
    }

    /**
     * Start audio using AWS Polly
     */
    function startPollyAudio(text) {
        showNotification('Loading audio...');

        var formData = new URLSearchParams();
        formData.append('action', 'polly_synthesize');
        formData.append('nonce', humanitarianAjax.nonce);
        formData.append('text', text.substring(0, 3000)); // Polly limit

        // Try to get post ID from body class
        var bodyEl = document.body;
        var postIdMatch = bodyEl.className.match(/postid-(\d+)/);
        if (postIdMatch) {
            formData.append('post_id', postIdMatch[1]);
        }

        fetch(humanitarianAjax.ajaxurl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (!isPlaying) return; // User may have stopped

            if (data.success && data.data.audio_url) {
                pollyAudio = new Audio(data.data.audio_url);
                pollyAudio.playbackRate = currentRate;

                pollyAudio.addEventListener('ended', function() {
                    stopAudio();
                    showNotification('Finished reading');
                });

                pollyAudio.addEventListener('error', function() {
                    console.log('Polly audio failed, falling back to browser TTS');
                    pollyAudio = null;
                    startWebSpeech(text);
                });

                pollyAudio.play();
                showNotification('Reading article (Polly)...');
                updatePlayPauseButton(true);
            } else {
                // Polly failed, use fallback
                console.log('Polly error:', data.data);
                startWebSpeech(text);
            }
        })
        .catch(function(err) {
            console.log('Polly request failed:', err);
            startWebSpeech(text);
        });
    }

    /**
     * Start audio using Web Speech API (fallback)
     */
    function startWebSpeech(text) {
        if (!synth) {
            showNotification('Speech synthesis not supported in this browser');
            stopAudio();
            return;
        }

        chunks = splitIntoChunks(text, 200);
        currentChunkIndex = 0;

        showNotification('Reading article...');
        readNextChunk();
    }

    /**
     * Split text into chunks for Web Speech API
     */
    function splitIntoChunks(text, maxLength) {
        var sentences = text.match(/[^.!?]+[.!?]+/g) || [text];
        var result = [];
        var currentChunk = '';

        for (var i = 0; i < sentences.length; i++) {
            var sentence = sentences[i];
            if ((currentChunk + sentence).length > maxLength && currentChunk.length > 0) {
                result.push(currentChunk.trim());
                currentChunk = sentence;
            } else {
                currentChunk += sentence;
            }
        }

        if (currentChunk.trim().length > 0) {
            result.push(currentChunk.trim());
        }

        return result;
    }

    /**
     * Read the next chunk (Web Speech API)
     */
    function readNextChunk() {
        if (currentChunkIndex >= chunks.length) {
            stopAudio();
            showNotification('Finished reading');
            return;
        }

        if (!isPlaying || isPaused) return;

        var chunk = chunks[currentChunkIndex];
        utterance = new SpeechSynthesisUtterance(chunk);

        var speedSelect = document.getElementById('voice-speed') || document.getElementById('audio-speed');
        utterance.rate = speedSelect ? parseFloat(speedSelect.value) : currentRate;
        utterance.lang = document.documentElement.lang || 'en-US';

        utterance.onend = function() {
            currentChunkIndex++;
            setTimeout(readNextChunk, 100);
        };

        utterance.onerror = function(e) {
            if (e.error === 'interrupted' || e.error === 'canceled') return;
            currentChunkIndex++;
            setTimeout(readNextChunk, 100);
        };

        // Chrome bug workaround
        clearInterval(resumeInterval);
        resumeInterval = setInterval(function() {
            if (synth && synth.speaking && !synth.paused) {
                synth.pause();
                synth.resume();
            }
        }, 10000);

        synth.speak(utterance);
        updatePlayPauseButton(true);
    }

    /**
     * Stop audio (both Polly and Web Speech)
     */
    function stopAudio() {
        // Stop Polly audio
        if (pollyAudio) {
            pollyAudio.pause();
            pollyAudio.currentTime = 0;
            pollyAudio = null;
        }

        // Stop Web Speech
        if (synth) {
            synth.cancel();
        }

        clearInterval(resumeInterval);
        resumeInterval = null;

        isPlaying = false;
        isPaused = false;
        utterance = null;
        chunks = [];
        currentChunkIndex = 0;

        hideVoicePlayer();
        updateVoiceButton(false);
    }

    /**
     * Toggle play/pause
     */
    function togglePlayPause() {
        if (pollyAudio) {
            // Polly mode
            if (isPaused) {
                pollyAudio.play();
                isPaused = false;
                updatePlayPauseButton(true);
            } else {
                pollyAudio.pause();
                isPaused = true;
                updatePlayPauseButton(false);
            }
        } else if (synth) {
            // Web Speech mode
            if (isPaused) {
                synth.resume();
                isPaused = false;
                updatePlayPauseButton(true);
            } else if (synth.speaking) {
                synth.pause();
                isPaused = true;
                updatePlayPauseButton(false);
            }
        }
    }

    /**
     * Restart with new rate (Web Speech)
     */
    function restartWithNewRate() {
        synth.cancel();
        setTimeout(readNextChunk, 100);
    }

    /**
     * Show voice player controls
     */
    function showVoicePlayer() {
        var player = document.getElementById('voice-player') || document.getElementById('audio-player');
        if (player) {
            player.style.display = 'flex';
            player.classList.add('is-active');
        }
        updatePlayPauseButton(true);
    }

    /**
     * Hide voice player controls
     */
    function hideVoicePlayer() {
        var player = document.getElementById('voice-player') || document.getElementById('audio-player');
        if (player) {
            player.style.display = 'none';
            player.classList.remove('is-active');
        }
    }

    /**
     * Update voice/listen button state
     */
    function updateVoiceButton(active) {
        var voiceBtn = document.getElementById('action-voice-btn');
        var listenButton = document.getElementById('listen-button');
        var listenButtonHero = document.getElementById('listen-button-hero');

        [voiceBtn, listenButton].forEach(function(btn) {
            if (btn) {
                if (active) {
                    btn.classList.add('is-active');
                } else {
                    btn.classList.remove('is-active');
                }
            }
        });

        if (listenButtonHero) {
            var textSpan = listenButtonHero.querySelector('.listen-text');
            if (active) {
                listenButtonHero.classList.add('is-active');
                if (textSpan) textSpan.textContent = 'Stop Listening';
            } else {
                listenButtonHero.classList.remove('is-active');
                if (textSpan) textSpan.textContent = 'Listen to Article';
            }
        }
    }

    /**
     * Update play/pause button icons
     */
    function updatePlayPauseButton(playing) {
        var containers = ['#voice-player', '#audio-player'];
        containers.forEach(function(sel) {
            var playIcon = document.querySelector(sel + ' .icon-play');
            var pauseIcon = document.querySelector(sel + ' .icon-pause');

            if (playIcon && pauseIcon) {
                playIcon.style.display = playing ? 'none' : 'block';
                pauseIcon.style.display = playing ? 'block' : 'none';
            }
        });
    }

    /**
     * Show notification toast
     */
    function showNotification(message) {
        var existing = document.querySelector('.audio-notification');
        if (existing) existing.remove();

        var notification = document.createElement('div');
        notification.className = 'notification audio-notification show';
        notification.textContent = message;
        notification.style.cssText = 'position:fixed;bottom:100px;left:50%;transform:translateX(-50%);background:#10b981;color:white;padding:12px 24px;border-radius:8px;z-index:10001;font-size:14px;box-shadow:0 4px 12px rgba(0,0,0,0.15);';
        document.body.appendChild(notification);

        setTimeout(function() {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.3s';
            setTimeout(function() { notification.remove(); }, 300);
        }, 2000);
    }

})();
