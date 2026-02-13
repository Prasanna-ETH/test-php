// SecureFlow JavaScript Test File
const express = require('express');
const app = express();
const { exec } = require('child_process');

// 🔴 1. Hardcoded Secret (High Severity)
// Dangerous: Secrets should be in environment variables
const apiKey = "SG.v2.abc123secretkey_testing_123";

app.get('/scan', (req, res) => {
    const userInput = req.query.data;
    const targetHost = req.query.host;

    // 🔴 2. DOM XSS / Insecure Assignment (Critical)
    // Dangerous: direct assignment to innerHTML
    const element = document.getElementById('output');
    element.innerHTML = userInput;

    // 🔴 3. Command Injection (Critical)
    // Dangerous: concatenating user input into shell commands
    exec("ping -c 4 " + targetHost, (error, stdout) => {
        console.log(stdout);
    });

    // 🔴 4. Remote Code Execution (Critical)
    // Dangerous: evaluating user-controlled strings
    eval(userInput);

    // 🔴 5. Insecure Redirect (Medium)
    window.location.assign(userInput);

    res.send("Scan initiated");
});
