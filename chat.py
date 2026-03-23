import json
import sys
import io
import re
import requests
sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding='utf-8')


# ----------------------
# LOAD USER ID
# ----------------------
try:
    with open("temp_user.txt", "r") as f:
        user_id = f.read().strip()
except:
    user_id = "guest"

try:
    with open("temp.json", "r", encoding="utf-8") as f:
        data = json.load(f)
        conversation = data["conversation"]
        user_id = data["user_id"]

    
    if not conversation:
        raise Exception("Empty conversation")

    user_input = conversation[-1]["content"].lower()

except Exception as e:
    print("ERROR: Invalid JSON or empty conversation")
    exit()


# ----------------------
# SAVE MEMORY TO PHP
# ----------------------
def save_memory(key, value):
    try:
        requests.post("http://localhost/project/save_memory.php", data={
            "key": key,
            "value": value,
            "user_id": user_id
        })
    except:
        pass

def load_memory():
    try:
        res = requests.post("http://localhost/project/get_memory.php", data={
            "user_id": user_id
        })
        return res.json()
    except:
        return {}
    

memory = load_memory()

memory_text = ""

for key, value in memory.items():
    memory_text += f"{key}: {value}\n"

messages = [
    {
        "role": "system",
        # "content": f"Tum ek helpful AI ho. User ki info:\n{memory_text}"
         "content": "You are a helpful AI assistant. Reply in simple Hinglish."
    }
]


# ----------------------
# EXTRACT MEMORY
# ----------------------
last_msg = conversation[-1]["content"].lower()

# NAME
match = re.search(r"my name is (\w+)", last_msg)
if match:
    name = match.group(1)
    save_memory("name", name)

# CITY
match = re.search(r"i live in (\w+)", last_msg)
if match:
    city = match.group(1)
    save_memory("city", city)

# PROFESSION
match = re.search(r"i am (.+)", last_msg)
if match:
    prof = match.group(1)
    save_memory("profession", prof)






    # ----------------------
# IMAGE DETECTION
# ----------------------


# if "image" in user_input or "photo" in user_input or "draw" in user_input:
#     try: 
#         import requests

#         API_URL = "https://api-inference.huggingface.co/models/stabilityai/stable-diffusion-2"
#         headers = {
#             "Authorization": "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"
#         }

#         response = requests.post(API_URL, headers=headers, json={
#             "inputs": user_input
#         })

#         if response.status_code == 200:
#             with open("output.png", "wb") as f:
#                 f.write(response.content)

#             print("IMAGE_GENERATED: output.png")
#         else:
#             print("ERROR: Image API failed")

#     except Exception as e:
#         print("ERROR:", str(e))
if any(word in user_input for word in ["image", "photo", "draw", "picture", "generate", "create"]):
    try:
        import time

        API_URL = "https://router.huggingface.co/hf-inference/models/stabilityai/stable-diffusion-xl-base-1.0"
        headers = {
            "Authorization": "Bearer "
        }

        clean_prompt = user_input.replace("draw", "").replace("image", "").replace("photo", "")
        final_prompt = f"High quality, detailed image: {clean_prompt}, 4k, realistic"

        response = requests.post(API_URL, headers=headers, json={
            "inputs": final_prompt
        })

        if response.status_code == 503:
            print("⏳ Model loading... try again")
            exit()

        if response.status_code == 200 and "image" in response.headers.get("content-type", ""):
            filename = f"output_{int(time.time())}.png"

            with open(filename, "wb") as f:
                f.write(response.content)

            # print(f"IMAGE_GENERATED: {filename}")
            print(json.dumps({
                "type": "image",
                "file": filename
            }))
        else:
            print(json.dumps({
                "type": "error",
                "message": response.text
            }))

    except Exception as e:
        print("ERROR:", str(e))

# ----------------------
# CHAT (Groq)
# ----------------------

else:
    
        from openai import OpenAI

        client = OpenAI(
            api_key="",
            base_url="https://api.groq.com/openai/v1"
        )

        messages = [
            {"role": "system", "content": "You are a smart AI assistant who explains everything in simple Hinglish. Be helpful and clear."}
        ]

        for msg in conversation:
           
            role = "user" if msg["role"] == "user" else "assistant"
            content = msg.get("content", "")
            if not content:
                continue
            messages.append({
                "role": role,
                "content": msg["content"]
            })

        response = client.chat.completions.create(
            model="llama-3.1-8b-instant",
            messages=messages,
            max_tokens=150
        )
       

        try:
            reply = None

            if hasattr(response, "choices") and len(response.choices) > 0:
                choice = response.choices[0]

                # ✅ CASE 1: message.content
                if hasattr(choice, "message") and hasattr(choice.message, "content"):
                    reply = choice.message.content

                # ✅ CASE 2: text (fallback)
                elif hasattr(choice, "text"):
                    reply = choice.text

            if not reply:
                reply = "⚠️ AI did not return valid content"

            print(str(reply).strip())

        except Exception as e:
            print("ERRORt:", str(e))

        

   