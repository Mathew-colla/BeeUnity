"""
BeeUnity - Disease Detection Model Training Script
Multi-class classification for disease and pest detection
"""

import os
import sys
import json
import numpy as np
import tensorflow as tf
from tensorflow import keras
from tensorflow.keras import layers
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler, LabelEncoder
import matplotlib.pyplot as plt

def load_training_data(data_file):
    """Load and prepare training data"""
    with open(data_file, 'r') as f:
        data = json.load(f)
    
    features = np.array([d['features'] for d in data])
    
    # Create multi-label targets
    disease_labels = np.array([d['label']['disease'] for d in data])
    pest_labels = np.array([d['label']['pest'] for d in data])
    
    return features, disease_labels, pest_labels

def create_model(input_shape):
    """Create multi-output model for disease and pest detection"""
    
    # Shared layers
    inputs = keras.Input(shape=(input_shape,))
    x = layers.Dense(128, activation='relu')(inputs)
    x = layers.BatchNormalization()(x)
    x = layers.Dropout(0.4)(x)
    
    x = layers.Dense(64, activation='relu')(x)
    x = layers.BatchNormalization()(x)
    x = layers.Dropout(0.3)(x)
    
    # Disease detection branch
    disease_branch = layers.Dense(32, activation='relu')(x)
    disease_branch = layers.Dropout(0.2)(disease_branch)
    disease_output = layers.Dense(1, activation='sigmoid', name='disease')(disease_branch)
    
    # Pest detection branch
    pest_branch = layers.Dense(32, activation='relu')(x)
    pest_branch = layers.Dropout(0.2)(pest_branch)
    pest_output = layers.Dense(1, activation='sigmoid', name='pest')(pest_branch)
    
    model = keras.Model(inputs=inputs, outputs=[disease_output, pest_output])
    
    model.compile(
        optimizer=keras.optimizers.Adam(learning_rate=0.001),
        loss={'disease': 'binary_crossentropy', 'pest': 'binary_crossentropy'},
        metrics={'disease': ['accuracy', 'AUC'], 'pest': ['accuracy', 'AUC']}
    )
    
    return model

def main():
    if len(sys.argv) < 2:
        print("ERROR: No data file provided")
        sys.exit(1)
    
    data_file = sys.argv[1]
    
    try:
        # Load data
        print("Loading training data...")
        features, disease_labels, pest_labels = load_training_data(data_file)
        
        print(f"Loaded {len(features)} training samples")
        
        # Split data
        X_train, X_test, y_disease_train, y_disease_test, y_pest_train, y_pest_test = train_test_split(
            features, disease_labels, pest_labels, test_size=0.2, random_state=42
        )
        
        # Normalize features
        print("Normalizing features...")
        scaler = StandardScaler()
        X_train_scaled = scaler.fit_transform(X_train)
        X_test_scaled = scaler.transform(X_test)
        
        # Create model
        print("Creating model...")
        model = create_model(X_train.shape[1])
        model.summary()
        
        # Callbacks
        early_stopping = keras.callbacks.EarlyStopping(
            monitor='val_loss',
            patience=20,
            restore_best_weights=True
        )
        
        # Train model
        print("Training model...")
        history = model.fit(
            X_train_scaled,
            {'disease': y_disease_train, 'pest': y_pest_train},
            validation_data=(
                X_test_scaled,
                {'disease': y_disease_test, 'pest': y_pest_test}
            ),
            epochs=100,
            batch_size=32,
            callbacks=[early_stopping],
            verbose=1
        )
        
        # Evaluate
        print("\nEvaluating model...")
        results = model.evaluate(
            X_test_scaled,
            {'disease': y_disease_test, 'pest': y_pest_test},
            verbose=0
        )
        
        print(f"Test results: {results}")
        
        # Save model
        model_dir = os.path.dirname(data_file)
        model_path = os.path.join(model_dir, 'disease_model.h5')
        model.save(model_path)
        print(f"\nModel saved to: {model_path}")
        
        # Save scaler
        scaler_params = {
            'mean': scaler.mean_.tolist(),
            'scale': scaler.scale_.tolist()
        }
        scaler_path = os.path.join(model_dir, 'disease_scaler.json')
        with open(scaler_path, 'w') as f:
            json.dump(scaler_params, f)
        
        print("\nTraining completed successfully!")
        
    except Exception as e:
        print(f"ERROR: {str(e)}")
        import traceback
        traceback.print_exc()
        sys.exit(1)

if __name__ == '__main__':
    main()
