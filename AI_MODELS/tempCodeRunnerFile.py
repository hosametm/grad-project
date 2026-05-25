from flask import Flask, request, jsonify
import numpy as np
import xgboost as xgb
import json
import plotly 
import os
from climate_cahnge import fig1, fig2, fig3, fig4, fig5, fig_table

app = Flask(__name__)

model = xgb.XGBRegressor()
model.load_model('climate_model.json') 



@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()
        
        input_data = np.array([data['features']])
        
        prediction = model.predict(input_data)
        
        result = {
            'status': 'success',
            'prediction': float(prediction[0]),
            'unit': 'Celsius'
        }
        return jsonify(result)

    except Exception as e:
        return jsonify({'status': 'error', 'message': str(e)})

@app.route('/api/temp-series')
def get_temp_series():
    try:
        with open('fig1.json', 'r') as f:
            fig_data = json.load(f)
        return jsonify(fig_data)
    except Exception as e:
        return jsonify({'error': str(e)}), 500
    

@app.route('/api/rain-temp-daily')
def get_rain_daily():
    try:
        with open('fig2.json', 'r') as f:
            fig_data = json.load(f)
        return jsonify(fig_data)
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/api/rain-temp-monthly')
def get_rain_monthly():
    try:
        with open('fig3.json', 'r') as f:
            fig_data = json.load(f)
        return jsonify(fig_data)
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/api/heatmap')
def get_heatmap():
    try:
        with open('fig4.json', 'r') as f:
            fig_data = json.load(f)
        return jsonify(fig_data)
    except Exception as e:
        return jsonify({'error': str(e)}), 500
@app.route('/api/solar-scatter')
def get_solar_scatter():
    try:
        with open('fig5.json', 'r') as f:
            fig_data = json.load(f)
        return jsonify(fig_data)
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/api/summary-table')
def get_summary_table():
    try:
        with open('fig_table.json', 'r') as f:
            fig_data = json.load(f)
        return jsonify(fig_data)
    except Exception as e:
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    app.run(debug=True, port=5000)