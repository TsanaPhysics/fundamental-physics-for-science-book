import os
import sys
import torch
from flowtts.inference import FlowTTSPipeline, ModelConfig, AudioConfig

# Check if Apple Silicon MPS is available, else CPU
device = "mps" if torch.backends.mps.is_available() else "cpu"
print(f"Using device: {device}")

# 1. Configure the model
# It will download checkpoints from Hugging Face biodatlab repository on first run
model_config = ModelConfig(
    language="th",
    model_type="F5",
    checkpoint="hf://biodatlab/ThonburianTTS/megaF5/mega_f5_last.safetensors",
    vocab_file="hf://biodatlab/ThonburianTTS/megaF5/mega_vocab.txt",
    vocoder="vocos",
    device=device
)

# 2. Configure audio settings
audio_config = AudioConfig(
    silence_threshold=-45,
    cfg_strength=2.5,
    speed=1.0
)

# 3. Initialize pipeline
print("Loading ThonburianTTS Pipeline...")
pipeline = FlowTTSPipeline(model_config=model_config, audio_config=audio_config)

# 4. Define paths (เลือกคลิปเสียงตัวอย่างที่คุณต้องการนำมาเป็นต้นแบบโคลนเสียง)
# มีให้เลือก 3 คลิปเสียงที่ถูกแปลงและตัดเสียงเงียบอัตโนมัติแล้ว:

# ตัวเลือกที่ 1: ความยาวประมาณ 3.39 วินาที
# ref_voice = "ref_samples/voice_sample_1.wav"
# ref_text = "สวัสดีครับ ยินดีที่ได้รู้จัก"

# ตัวเลือกที่ 2: ความยาวประมาณ 6.10 วินาที (แนะนำ: ความยาวพอดีและข้อความตรงกันเป๊ะ)
ref_voice = "ref_samples/voice_sample_2.wav"
ref_text = "สวัสดีครับ ยินดีที่ได้รู้จัก วันนี้ผมทดสอบโคลนนิ่งระบบเสียงภาษาไทยครับ"

# ตัวเลือกที่ 3: ความยาวประมาณ 9.16 วินาที (ปรับปรุงแล้ว: ใช้ temp_short_ref.wav ที่เงียบและตัดแบ่งเรียบร้อยแล้ว)
# ref_voice = "ref_samples/temp_short_ref.wav"
# ref_text = "สวัสดีครับ วันนี้ผมโคลนนิ่งเสียงภาษาไทยครับ ทดสอบระบบเสียงโคลนนิ่งภาษาไทย ยินดีที่ได้รู้จักทุกท่าน ในวิชาฟิสิกส์นั้น การคำนวณคือพื้นฐาน สิ่งที่สำคัญคือความเข้าใจในธรรมชาติของวิชาฟิสิกส์"

# Target text you want to synthesize in your voice
text_to_speak = "ในบทเรียนนี้ เราจะมาศึกษาเวกเตอร์ในโลกจุลชีววิทยาและการเคลื่อนที่ของแบคทีเรียกันครับ"

output_file = "cloned_output.wav"

if not os.path.exists(ref_voice):
    print(f"ERROR: Reference audio file '{ref_voice}' not found.")
    print("Please select one of the processed voice samples in ref_samples/ folder.")
    sys.exit(1)

print(f"Generating cloned voice for: '{text_to_speak}'...")
try:
    output_path = pipeline(
        text=text_to_speak,
        ref_voice=ref_voice,
        ref_text=ref_text,
        output_file=output_file
    )
    print(f"SUCCESS! Cloned speech generated at: {output_path}")
except Exception as e:
    print(f"Error during voice cloning: {e}")
