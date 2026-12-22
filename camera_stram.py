from flask import Flask, Response
import cv2

app = Flask(__name__)

RTSP_URL = "rtsp://dev_tapo:123@Developer@192.168.29.40/stream1"

def generate_frames():
    cap = cv2.VideoCapture(RTSP_URL)

    if not cap.isOpened():
        print("Error: Cannot open RTSP stream")
        return

    while True:
        success, frame = cap.read()
        if not success:
            break
        
        # Encode frame as JPEG
        ret, buffer = cv2.imencode('.jpg', frame)
        if not ret:
            continue

        frame_bytes = buffer.tobytes()

        # MJPEG stream format
        yield (
            b'--frame\r\n'
            b'Content-Type: image/jpeg\r\n\r\n' + frame_bytes + b'\r\n'
        )

@app.route('/video_feed')
def video_feed():
    return Response(
        generate_frames(),
        mimetype='multipart/x-mixed-replace; boundary=frame'
    )

if __name__ == "__main__":
    # 0.0.0.0 so it’s accessible from your CRM/web server
    app.run(host="0.0.0.0", port=5000, debug=False, threaded=True)
