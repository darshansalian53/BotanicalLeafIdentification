from flask import Flask, request, render_template, send_from_directory, jsonify
from ultralyticsplus import YOLO, render_result
from PIL import Image
import os
import json
import time

# Initialize Flask app
app = Flask(__name__)

# Load the pre-trained YOLO model
model = YOLO('best.pt')

# Set model parameters
model.overrides['conf'] = 0.25  # Confidence threshold
model.overrides['iou'] = 0.45   # IoU threshold
model.overrides['agnostic_nms'] = False
model.overrides['max_det'] = 1000

# Create 'uploads' folder if it doesn't exist
UPLOAD_FOLDER = 'uploads'
if not os.path.exists(UPLOAD_FOLDER):
    os.makedirs(UPLOAD_FOLDER)

# Configure Flask to serve the uploads
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER

# Load plant information from JSON file


def load_plant_data():
    try:
        with open('plant_info.json', 'r') as file:
            data = json.load(file)
            return {plant['name'].lower(): plant for plant in data['plants']}
    except Exception as e:
        print(f"Error loading plant data: {e}")
        return {}

# Get plant information by name


def get_plant_info(plant_name):
    plants_data = load_plant_data()
    return plants_data.get(plant_name.lower(), {
        'name': plant_name,
        'description': 'Information not available.',
        'medical_benefits': 'No medical benefits information available.'
    })

@app.route('/')
def index():
    return render_template('index2.html')

@app.route('/upload', methods=['POST'])
def upload_image():
    if 'image' not in request.files:
        return jsonify({
            'success': False,
            'message': "No image uploaded"
        }), 400

    file = request.files['image']

    if file.filename == '':
        return jsonify({
            'success': False,
            'message': "No selected file"
        }), 400

    try:
        # Process the uploaded image
        image = Image.open(file.stream)
        results = model.predict(image)
        rendered_image = render_result(model=model, image=image, result=results[0])

        # Save the rendered image
        saved_image_path = os.path.join(UPLOAD_FOLDER, 'result_image.png')
        rendered_image.save(saved_image_path)

        # Check if any detections were made
        if results[0].boxes and len(results[0].boxes.cls) > 0:
            class_index = int(results[0].boxes.cls[0].tolist())  # Convert tensor to integer
            plant_name = model.names[class_index]  # Get class name from model
        else:
            plant_name = "Unknown"

        # Get plant information
        plant_info = get_plant_info(plant_name)

        # Return response with detection results
        return jsonify({
            'success': True,
            'plant_name': plant_name,
            'description': plant_info['description'],
            'medical_benefits': plant_info['medical_benefits'],
            'image_url': f'/uploads/result_image.png?t={int(time.time())}'
        })

    except Exception as e:
        return jsonify({
            'success': False,
            'message': str(e)
        }), 500

@app.route('/uploads/<filename>')
def uploaded_file(filename):
    return send_from_directory(app.config['UPLOAD_FOLDER'], filename)

if __name__ == '__main__':
    app.run(debug=True, port=5001)
