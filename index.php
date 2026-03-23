<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Chatbot</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial;
    background: #0f172a;
    color: white;
}

/* LAYOUT */
.container {
    display: flex;
    height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    background: #020617;
    padding: 15px;
    overflow-y: auto;
    border-right: 1px solid #1e293b;
}

.sidebar h3 {
    margin-top: 0;
}

/* CHAT AREA */
.chat-area {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* HEADER */
.header {
    padding: 15px;
    background: #1e293b;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* CHATBOX */
#chatbox {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    scroll-behavior: smooth;
}

/* MESSAGE */
.message {
    margin: 10px 0;
    display: flex;
}

.user {
    justify-content: flex-end;
}

.ai {
    justify-content: flex-start;
}

/* BUBBLE */
.bubble {
    padding: 12px 16px;
    border-radius: 16px;
    max-width: 65%;
    word-wrap: break-word;
    font-size: 14px;
    line-height: 1.4;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.user .bubble {
    background: #3b82f6;
}

.ai .bubble {
    background: #334155;
}

/* TYPING */
.typing .bubble {
    opacity: 0.6;
    font-style: italic;
}

/* INPUT */
.input-area {
    display: flex;
    background: #1e293b;
    padding: 10px;
    border-top: 1px solid #334155;
    position: sticky;
    bottom: 0;
}

.input-area input {
    flex: 1;
    padding: 12px;
    border-radius: 12px;
    border: none;
    outline: none;
    font-size: 14px;
}

.input-area button {
    margin-left: 10px;
    padding: 12px 18px;
    background: #3b82f6;
    border: none;
    color: white;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.2s;
}

.input-area button:hover {
    background: #2563eb;
}

/* SCROLLBAR */
#chatbox::-webkit-scrollbar {
    width: 6px;
}
#chatbox::-webkit-scrollbar-thumb {
    background: #475569;
    border-radius: 10px;
}

/* 📱 MOBILE */
@media (max-width: 768px) {

    .container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        height: 100px;
        display: flex;
        overflow-x: auto;
        gap: 10px;
    }

    .chat-area {
        height: calc(100vh - 100px);
    }

    .bubble {
        max-width: 85%;
    }

    .input-area input {
        font-size: 13px;
    }

    .input-area button {
        padding: 10px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>🧠 Memory</h3>
        <div id="memoryBox"></div>
    </div>

    <!-- CHAT AREA -->
    <div class="chat-area">
        
        <div class="header">
            <h3 id="username">🤖 AI Chat</h3>
            <a href="logout.php" style="color:white;">Logout</a>
        </div>

        <div id="chatbox"></div>

        <div class="input-area">
            <input id="msg" placeholder="Type message...">
            <button onclick="send()">Send</button>
        </div>

    </div>

</div>

<script>
let chatbox = document.getElementById("chatbox");
let conversation = [];
let user_id = localStorage.getItem("user_id");
console.log(user_id)
// LOAD CHAT
async function loadChat(){
    try{
        const res = await fetch("load_chat.php");
        const data = await res.json();

        chatbox.innerHTML = "";
        conversation = [];

        data.forEach(msg=>{
            let text = msg.content || msg.message || "";
            addMessage(msg.role, text);

            conversation.push({
                role: msg.role,
                content: text
            });
        });

        scrollBottom();
    }catch(err){
        addMessage("ai","Error loading chat");
    }
}

// ADD MESSAGE
function addMessage(role, text){
    let div = document.createElement("div");
    div.className = "message " + (role === "user" ? "user" : "ai");

    let bubble = document.createElement("div");
    bubble.className = "bubble";
    // bubble.innerText = text;
    if(text.endsWith(".png")){
        bubble.innerHTML = `
            <img src="${text}" style="max-width:250px;border-radius:10px;">
            <br>
            <a href="${text}" download>⬇️ Download</a>
        `;
    } else {
        bubble.innerText = text;
    }

    div.appendChild(bubble);
    chatbox.appendChild(div);
}

// SCROLL
function scrollBottom(){
    setTimeout(()=>{
        chatbox.scrollTop = chatbox.scrollHeight;
    }, 50);
}

// SEND MESSAGE
// async function send(){
//     let input = document.getElementById("msg");
//     let msg = input.value.trim();

//     if(!msg) return;

//     addMessage("user", msg);
//     input.value = "";

//     conversation.push({role:"user", content: msg});

//     let typingDiv = showTyping();

//     try{
//         const res = await fetch("chat.php",{
//             method:"POST",
//             headers:{"Content-Type":"application/json"},
//              body: JSON.stringify({
//                         conversation: conversation,
//                         user_id: user_id
//                     })
//         });

//         //let data = await res.text();

//         //typingDiv.remove();
//         //typingEffect(data);

//         //conversation.push({role:"assistant", content: data});
//         let data = await res.json();

//         typingDiv.remove();

//         if(data.type === "image"){

//             // IMAGE MESSAGE
//             let div = document.createElement("div");
//             div.className = "message ai";

//             let bubble = document.createElement("div");
//             bubble.className = "bubble";

//             bubble.innerHTML = `
//                 <img src="${data.file}" style="max-width:250px;border-radius:10px;">
//                 <br>
//                 <a href="${data.file}" download style="color:#3b82f6;">⬇️ Download</a>
//             `;

//             div.appendChild(bubble);
//             chatbox.appendChild(div);

//             conversation.push({
//                 role:"assistant",
//                 content: data.file
//             });

//         } else {

//             // TEXT MESSAGE
//             typingEffect(data.message);

//             conversation.push({
//                 role:"assistant",
//                 content: data.message
//             });
//         }

//         scrollBottom();

//     }catch(err){
//         typingDiv.remove();
//         addMessage("ai","Server error");
//     }
// }
async function send(){
    let input = document.getElementById("msg");
    let msg = input.value.trim();

    if(!msg) return;

    addMessage("user", msg);
    input.value = "";

    conversation.push({role:"user", content: msg});

    let typingDiv = showTyping();

    try{
        const res = await fetch("chat.php",{
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body: JSON.stringify({
                conversation: conversation
            })
        });

        let data = await res.json(); // ✅ IMPORTANT

        typingDiv.remove();

        if(data.type === "image"){

            let div = document.createElement("div");
            div.className = "message ai";

            let bubble = document.createElement("div");
            bubble.className = "bubble";

            bubble.innerHTML = `
                <img src="${data.file}" style="max-width:250px;border-radius:10px;">
                <br>
                <a href="${data.file}" download>⬇️ Download</a>
            `;

            div.appendChild(bubble);
            chatbox.appendChild(div);

            conversation.push({
                role:"assistant",
                content: data.file
            });

        } else {

            typingEffect(data.message);

            conversation.push({
                role:"assistant",
                content: data.message
            });
        }

        scrollBottom();

    }catch(err){
        typingDiv.remove();
        addMessage("ai","Server error");
    }
}

// ENTER KEY
document.getElementById("msg").addEventListener("keypress", function(e){
    if(e.key === "Enter"){
        send();
    }
});

// TYPING EFFECT
function typingEffect(text){
    let div = document.createElement("div");
    div.className = "message ai";

    let bubble = document.createElement("div");
    bubble.className = "bubble";

    div.appendChild(bubble);
    chatbox.appendChild(div);

    let i = 0;

    function type(){
        if(i < text.length){
            bubble.innerHTML = text.substring(0, i + 1);
            i++;
            scrollBottom();
            setTimeout(type, 10);
        }
    }

    type();
}

// SHOW TYPING
function showTyping(){
    let div = document.createElement("div");
    div.className = "message ai typing";

    let bubble = document.createElement("div");
    bubble.className = "bubble";
    bubble.innerText = "Typing...";

    div.appendChild(bubble);
    chatbox.appendChild(div);

    scrollBottom();
    return div;
}

// LOAD MEMORY
async function loadMemory(){
    try{
        const res = await fetch("load_memory.php");
        const data = await res.json();

        let box = document.getElementById("memoryBox");
        box.innerHTML = "";

        for(let key in data){
            box.innerHTML += `<div>${key}: ${data[key]}</div>`;
        }

        if(data.name){
            document.getElementById("username").innerText = "🤖 AI - " + data.name;
        }
    }catch(e){}
}

// INIT
loadChat();
loadMemory();
</script>

</body>
</html>