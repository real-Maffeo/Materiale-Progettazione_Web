let snowflakes = [];
let canvas;
let ctx;
let previousTime = null;

// Ogni fiocco contiene soltanto i dati necessari al disegno e al movimento.
function createSnowflake(x, y) {
    return {
        x_pos: x,
        y_pos: y,
        size: Math.max(0.3, Math.random()),
        rotation: Math.PI * Math.random()
    };
}

function drawLines() {
    ctx.beginPath();
    ctx.lineWidth = 2;
    ctx.moveTo(-10, 0);
    ctx.lineTo(10, 0);
    ctx.moveTo(0, -10);
    ctx.lineTo(0, 10);
    ctx.moveTo(-5, 5);
    ctx.lineTo(5, -5);
    ctx.moveTo(5, 5);
    ctx.lineTo(-5, -5);
    ctx.strokeStyle = "#FFFFFF";
    ctx.stroke();
}

function drawSnowflake(snowflake) {
    ctx.save();
    ctx.translate(snowflake.x_pos, snowflake.y_pos);
    ctx.scale(snowflake.size, snowflake.size);
    ctx.rotate(snowflake.rotation);
    drawLines();
    ctx.restore();
}

function updateSnowflake(snowflake, elapsedTime) {
    // 50 pixel al secondo, indipendentemente dalla frequenza dei fotogrammi.
    snowflake.y_pos += 50 * elapsedTime;
    if (snowflake.y_pos >= canvas.height) {
        snowflake.x_pos = Math.floor(Math.random() * canvas.width);
        snowflake.y_pos = -(20 * snowflake.size);
    }
}

function begin() {
    canvas = document.getElementById('snowflakes_canvas');
    ctx = canvas.getContext('2d');
    const snowflakes_number = Math.max(Math.floor(Math.random() * canvas.width), 100);

    for (let i = 0; i < snowflakes_number; i++) {
        let x_pos = Math.floor(Math.random() * canvas.width);
        let y_pos = -Math.floor(Math.random() * canvas.height);
        snowflakes.push(createSnowflake(x_pos, y_pos));
    }
    previousTime = null;
    requestAnimationFrame(drawSnowflakes);
}

function drawSnowflakes(timestamp) {
    // requestAnimationFrame fornisce il tempo in millisecondi.
    let elapsedTime = 0;
    if (previousTime !== null) {
        elapsedTime = (timestamp - previousTime) / 1000;
    }
    previousTime = timestamp;

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    for (let i = 0; i < snowflakes.length; i++) {
        updateSnowflake(snowflakes[i], elapsedTime);
        drawSnowflake(snowflakes[i]);
    }
    requestAnimationFrame(drawSnowflakes);
}
