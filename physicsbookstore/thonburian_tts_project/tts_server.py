import os
import torch
from fastapi import FastAPI, HTTPException
from fastapi.responses import FileResponse
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from flowtts.inference import FlowTTSPipeline, ModelConfig, AudioConfig

app = FastAPI(title="ThonburianTTS Local API Server")

# Enable CORS so local HTML labs can fetch audio
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# 1. Initialize Pipeline (Uses M5 Pro GPU/MPS)
device = "mps" if torch.backends.mps.is_available() else "cpu"
print(f"Server initializing model on device: {device}...")

model_config = ModelConfig(
    language="th",
    model_type="F5",
    checkpoint="hf://biodatlab/ThonburianTTS/megaF5/mega_f5_last.safetensors",
    vocab_file="hf://biodatlab/ThonburianTTS/megaF5/mega_vocab.txt",
    vocoder="vocos",
    device=device
)

audio_config = AudioConfig(
    silence_threshold=-45,
    cfg_strength=2.5,
    speed=0.8
)

pipeline = FlowTTSPipeline(model_config=model_config, audio_config=audio_config)
print("ThonburianTTS pipeline loaded successfully!")

class TTSRequest(BaseModel):
    text: str
    sample_index: int = 2  # Choose sample 1, 2, or 3

@app.post("/api/tts")
async def generate_speech(request: TTSRequest):
    # Determine the reference voice file and text based on sample index
    if request.sample_index == 2:
        ref_voice = "ref_samples/voice_sample_2.wav"
        ref_text = "สวัสดีครับ ยินดีที่ได้รู้จัก วันนี้ผมทดสอบโคลนนิ่งระบบเสียงภาษาไทยครับ"
    elif request.sample_index == 1:
        ref_voice = "ref_samples/voice_sample_1.wav"
        ref_text = "สวัสดีครับ ยินดีที่ได้รู้จัก"
    elif request.sample_index == 3:
        ref_voice = "ref_samples/temp_short_ref.wav"
        ref_text = "สวัสดีครับ วันนี้ผมโคลนนิ่งเสียงภาษาไทยครับ ทดสอบระบบเสียงโคลนนิ่งภาษาไทย ยินดีที่ได้รู้จักทุกท่าน ในวิชาฟิสิกส์นั้น การคำนวณคือพื้นฐาน สิ่งที่สำคัญคือความเข้าใจในธรรมชาติของวิชาฟิสิกส์"
    else:
        raise HTTPException(status_code=400, detail="Invalid sample_index (must be 1, 2, or 3)")

    if not os.path.exists(ref_voice):
        raise HTTPException(status_code=404, detail=f"Reference audio '{ref_voice}' not found.")

    output_file = "temp_api_output.wav"
    
    try:
        print(f"Generating audio for: '{request.text}' using sample {request.sample_index}")
        pipeline(
            text=request.text,
            ref_voice=ref_voice,
            ref_text=ref_text,
            output_file=output_file
        )
        return FileResponse(output_file, media_type="audio/wav", filename="speech.wav")
    except Exception as e:
        print(f"Error during synthesis: {e}")
        raise HTTPException(status_code=500, detail=str(e))

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="127.0.0.1", port=8000)
