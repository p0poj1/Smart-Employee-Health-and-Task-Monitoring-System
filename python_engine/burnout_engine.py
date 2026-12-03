import sys
import json
import mysql.connector
from datetime import datetime

DB_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "sehtms_db"  # Change to smart_employee_db if your .env uses that name
}

def run_risk_analysis(user_id):
    conn = mysql.connector.connect(**DB_CONFIG)
    cursor = conn.cursor(dictionary=True)

    # 1. Latest biometric telemetry (Xiaomi Smart Band 9 Active)
    cursor.execute("""
        SELECT heart_rate_bpm, sleep_minutes, spo2, stress_level
        FROM biometric_logs
        WHERE user_id = %s
        ORDER BY biometric_id DESC LIMIT 1
    """, (user_id,))
    bio = cursor.fetchone() or {}

    heart_rate = bio.get("heart_rate_bpm") if bio.get("heart_rate_bpm") is not None else 75
    sleep_minutes = bio.get("sleep_minutes") if bio.get("sleep_minutes") is not None else 420

    # 2. 7-day workload & overtime summary
    cursor.execute("""
        SELECT
            COALESCE(SUM(overtime_hours), 0) AS total_ot,
            COUNT(CASE WHEN status = 'in_progress' THEN 1 END) AS active_tasks
        FROM task_logs
        WHERE user_id = %s AND log_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    """, (user_id,))
    tasks = cursor.fetchone() or {"total_ot": 0, "active_tasks": 0}

    # 3. Latest subjective wellbeing check-in
    cursor.execute("""
        SELECT mood_level, energy_level, stress_level
        FROM wellbeing_checkins
        WHERE user_id = %s
        ORDER BY checkin_date DESC, updated_at DESC LIMIT 1
    """, (user_id,))
    checkin = cursor.fetchone() or {"mood_level": 4, "energy_level": 4, "stress_level": 2}

    # --- BURNOUT SCORE FORMULA (0 - 100) ---
    score = 0.0
    recs = []
    factors = []

    # A. Biometrics Factor (Max 40)
    sleep_hours = float(sleep_minutes) / 60.0
    if sleep_hours < 5.0:
        score += 25
        factors.append(f"critical sleep deficit ({sleep_hours:.1f} hrs)")
        recs.append("Sleep is below 5 hours. Aim for at least 7 hours of recovery tonight.")
    elif sleep_hours < 6.5:
        score += 12
        factors.append(f"short sleep ({sleep_hours:.1f} hrs)")
        recs.append("Sleep duration is slightly low. Try winding down 30 minutes earlier.")

    if float(heart_rate) > 95:
        score += 15
        factors.append(f"elevated heart rate ({heart_rate} bpm)")
        recs.append("Resting heart rate is elevated. Take a 5-minute breathing break.")

    # B. Workload & Overtime Factor (Max 35)
    total_ot = float(tasks["total_ot"] or 0)
    active_tasks = int(tasks["active_tasks"] or 0)

    if total_ot > 15:
        score += 25
        factors.append(f"heavy overtime ({total_ot:.1f} hrs)")
        recs.append("Weekly overtime exceeds 15 hours. Redistribute tasks or schedule recovery time.")
    elif total_ot > 8:
        score += 12
        factors.append(f"moderate overtime ({total_ot:.1f} hrs)")
        recs.append("Overtime is climbing. Take a 10-minute break every 2 hours.")

    if active_tasks > 5:
        score += 10
        factors.append(f"{active_tasks} active tasks")
        recs.append("Multiple tasks are running concurrently. Prioritize by deadline.")

    # C. Subjective Wellbeing Factor (Max 25)
    if int(checkin["energy_level"]) <= 2:
        score += 15
        factors.append("low energy level")
        recs.append("Energy is low. Stay hydrated and avoid late-night work sessions.")
    if int(checkin["mood_level"]) <= 2 or int(checkin["stress_level"]) >= 4:
        score += 10
        factors.append("high workplace/emotional stress")
        recs.append("Stress levels are elevated. Check in with your manager if workload feels heavy.")

    final_score = round(min(score, 100.0), 2)

    if final_score >= 70:
        risk_tier = "High"
    elif final_score >= 40:
        risk_tier = "Moderate"
    else:
        risk_tier = "Low"
        if not recs:
            recs.append("Your workload and physiological balance are optimal. Keep it up!")

    ai_summary = (
        f"Burnout Score: {final_score}/100 ({risk_tier} Risk). "
        + (f"Detected factors: {', '.join(factors)}." if factors else "All indicators are within healthy ranges.")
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