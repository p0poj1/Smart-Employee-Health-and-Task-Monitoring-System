import sys
import json
import mysql.connector
from datetime import datetime

DB_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "smart_employee_db"
}

def run_risk_analysis(user_id):
    conn = mysql.connector.connect(**DB_CONFIG)
    cursor = conn.cursor(dictionary=True)

    # 1. Data biometrik terkini (Xiaomi Band 9)
    cursor.execute("""
        SELECT heart_rate_bpm, sleep_minutes, spo2, stress_level
        FROM biometric_logs
        WHERE user_id = %s
        ORDER BY biometric_id DESC LIMIT 1
    """, (user_id,))
    bio = cursor.fetchone() or {"heart_rate_bpm": 75, "sleep_minutes": 420, "spo2": 98, "stress_level": 30}

    # 2. Data tugasan & overtime 7 hari terkini
    cursor.execute("""
        SELECT 
            COALESCE(SUM(overtime_hours), 0) AS total_ot,
            COUNT(CASE WHEN status = 'in_progress' THEN 1 END) AS active_tasks
        FROM task_logs
        WHERE user_id = %s AND log_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    """, (user_id,))
    tasks = cursor.fetchone() or {"total_ot": 0, "active_tasks": 0}

    # 3. Data check-in kesejahteraan terkini
    cursor.execute("""
        SELECT mood_level, energy_level, stress_level
        FROM wellbeing_checkins
        WHERE user_id = %s
        ORDER BY checkin_id DESC LIMIT 1
    """, (user_id,))
    checkin = cursor.fetchone() or {"mood_level": 4, "energy_level": 4, "stress_level": 2}

    # --- FORMULA SKOR BURNOUT (0 - 100) ---
    score = 0.0
    recs = []
    factors = []

    # Faktor Tidur & Jantung (Max 40)
    sleep_hours = bio["sleep_minutes"] / 60.0
    if sleep_hours < 5.0:
        score += 25
        factors.append(f"tidur kritikal ({sleep_hours:.1f} jam)")
        recs.append("Tidur kurang dari 5 jam. Sasarkan rehat minimum 7 jam malam ini.")
    elif sleep_hours < 6.5:
        score += 12
        factors.append(f"tidur singkat ({sleep_hours:.1f} jam)")
        recs.append("Tempoh tidur agak singkat. Cuba tidur 30 minit lebih awal.")

    if bio["heart_rate_bpm"] > 95:
        score += 15
        factors.append(f"degupan jantung tinggi ({bio['heart_rate_bpm']} bpm)")
        recs.append("Kadar degupan jantung rehat tinggi. Ambil masa 5 minit untuk latihan pernafasan.")

    # Faktor Overtime & Tugasan (Max 35)
    total_ot = float(tasks["total_ot"])
    if total_ot > 15:
        score += 25
        factors.append(f"overtime tinggi ({total_ot:.1f} jam)")
        recs.append("Overtime melebihi 15 jam minggu ini. Agihkan semula tugasan atau jadualkan rehat.")
    elif total_ot > 8:
        score += 12
        factors.append(f"overtime sederhana ({total_ot:.1f} jam)")
        recs.append("Overtime mula meningkat. Ambil rehat pendek 10 minit setiap 2 jam.")

    if tasks["active_tasks"] > 5:
        score += 10
        factors.append(f"{tasks['active_tasks']} tugasan aktif")
        recs.append("Banyak tugasan sedang berjalan serentak. Susun keutamaan mengikut tarikh akhir.")

    # Faktor Wellbeing Check-in (Max 25)
    if checkin["energy_level"] <= 2:
        score += 15
        factors.append("tahap tenaga rendah")
        recs.append("Tahap tenaga rendah. Pastikan hidrasi mencukupi dan elakkan kerja lewat malam.")
    if checkin["mood_level"] <= 2 or checkin["stress_level"] >= 4:
        score += 10
        factors.append("tekanan emosi/kerja tinggi")
        recs.append("Tahap tekanan meningkat. Bincang dengan pengurus jika beban kerja terlalu berat.")

    final_score = round(min(score, 100.0), 2)

    if final_score >= 70:
        risk_tier = "High"
    elif final_score >= 40:
        risk_tier = "Moderate"
    else:
        risk_tier = "Low"
        if not recs:
            recs.append("Keseimbangan kerja dan kesihatan anda berada pada tahap optimum. Teruskan!")

    ai_summary = (
        f"Skor burnout: {final_score}/100 ({risk_tier} Risk). "
        + (f"Faktor dikesan: {', '.join(factors)}." if factors else "Semua indikator berada dalam paras sihat.")
    )
    recommendation_text = " | ".join(recs)

    now = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
    cursor.execute("""
        INSERT INTO burnout_assessments (user_id, calculated_score, risk_tier, recommendation, ai_summary, created_at, updated_at)
        VALUES (%s, %s, %s, %s, %s, %s, %s)
    """, (user_id, final_score, risk_tier, recommendation_text, ai_summary, now, now))

    conn.commit()
    cursor.close()
    conn.close()

    return {
        "calculated_score": final_score,
        "risk_tier": risk_tier,
        "recommendation": recommendation_text,
        "ai_summary": ai_summary
    }

if __name__ == "__main__":
    uid = int(sys.argv[1]) if len(sys.argv) > 1 else 4
    print(json.dumps(run_risk_analysis(uid)))