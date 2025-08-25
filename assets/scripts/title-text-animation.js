    const phrases = [
    "online marketing",
    "web development",
    "business consulting"
    ];

    const typingSpeed = 100;
    const erasingSpeed = 50;
    const pauseTime = 1500;

    const dynamicText = document.querySelector('.dynamic-text');

    async function typePhrase(phrase) {
    for (let char of phrase) {
    dynamicText.textContent += char;
    await new Promise(resolve => setTimeout(resolve, typingSpeed));
}
}

    async function erasePhrase() {
    while (dynamicText.textContent.length > 0) {
    dynamicText.textContent = dynamicText.textContent.slice(0, -1);
    await new Promise(resolve => setTimeout(resolve, erasingSpeed));
}
}

    async function animateText() {
    while (true) {
    for (let phrase of phrases) {
    await typePhrase(phrase);
    await new Promise(resolve => setTimeout(resolve, pauseTime));
    await erasePhrase();
}
}
}

    animateText();
