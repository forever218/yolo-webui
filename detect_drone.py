#!/usr/bin/env python3
import argparse
import json
import time
import sys
from pathlib import Path
import cv2
import torch
from ultralytics import YOLO

class DroneDetector:
    def __init__(self, model_path, confidence_threshold=0.5):
        """
        初始化无人机检测器
        
        Args:
            model_path: YOLO模型文件路径
            confidence_threshold: 置信度阈值
        """
        self.model_path = model_path
        self.confidence_threshold = confidence_threshold
        self.model = None
        self.load_model()
    
    def load_model(self):
        """加载YOLO模型"""
        try:
            self.model = YOLO(self.model_path)
            print(f"Model loaded successfully from {self.model_path}")
        except Exception as e:
            print(f"Error loading model: {e}")
            sys.exit(1)
    
    def detect(self, image_path, output_image_path=None):
        """
        检测图像中的无人机
        
        Args:
            image_path: 图像文件路径
            output_image_path: 输出带检测框的图像路径
            
        Returns:
            dict: 检测结果
        """
        start_time = time.time()
        
        try:
            # 读取图像
            image = cv2.imread(image_path)
            if image is None:
                raise ValueError(f"Could not read image from {image_path}")
            
            # 复制原图用于绘制检测框
            annotated_image = image.copy()
            
            # 进行检测
            results = self.model(image, conf=self.confidence_threshold)
            
            # 解析结果
            detected_objects = []
            total_drones = 0
            
            # 定义颜色和字体
            colors = [(0, 255, 0), (255, 0, 0), (0, 0, 255), (255, 255, 0), (255, 0, 255)]
            font = cv2.FONT_HERSHEY_SIMPLEX
            font_scale = 0.6
            thickness = 2
            
            for result in results:
                boxes = result.boxes
                if boxes is not None:
                    for i, box in enumerate(boxes):
                        # 获取边界框坐标
                        x1, y1, x2, y2 = box.xyxy[0].cpu().numpy()
                        confidence = float(box.conf[0].cpu().numpy())
                        class_id = int(box.cls[0].cpu().numpy())
                        
                        # 获取类别名称
                        class_name = self.model.names[class_id] if class_id in self.model.names else "drone"
                        
                        # 转换坐标为整数
                        x1, y1, x2, y2 = int(x1), int(y1), int(x2), int(y2)
                        
                        # 选择颜色
                        color = colors[i % len(colors)]
                        
                        # 绘制边界框
                        cv2.rectangle(annotated_image, (x1, y1), (x2, y2), color, thickness)
                        
                        # 准备标签文本
                        label = f"{class_name} {confidence:.2f}"
                        label_size = cv2.getTextSize(label, font, font_scale, thickness)[0]
                        
                        # 绘制标签背景
                        cv2.rectangle(annotated_image, 
                                    (x1, y1 - label_size[1] - 10), 
                                    (x1 + label_size[0], y1), 
                                    color, -1)
                        
                        # 绘制标签文字
                        cv2.putText(annotated_image, label, 
                                  (x1, y1 - 5), 
                                  font, font_scale, (255, 255, 255), thickness)
                        
                        # 绘制中心点
                        center_x, center_y = (x1 + x2) // 2, (y1 + y2) // 2
                        cv2.circle(annotated_image, (center_x, center_y), 5, color, -1)
                        
                        detected_object = {
                            "class_name": class_name,
                            "confidence": round(confidence, 3),
                            "bbox": {
                                "x1": round(float(x1), 2),
                                "y1": round(float(y1), 2),
                                "x2": round(float(x2), 2),
                                "y2": round(float(y2), 2)
                            },
                            "center": {
                                "x": round(float(center_x), 2),
                                "y": round(float(center_y), 2)
                            },
                            "area": round(float((x2 - x1) * (y2 - y1)), 2)
                        }
                        
                        detected_objects.append(detected_object)
                        total_drones += 1
            
            # 保存带注释的图像
            annotated_image_path = None
            if output_image_path:
                cv2.imwrite(output_image_path, annotated_image)
                annotated_image_path = output_image_path
                print(f"Annotated image saved to: {output_image_path}")
            
            processing_time = round(time.time() - start_time, 3)
            
            result_data = {
                "detected_objects": detected_objects,
                "total_drones": total_drones,
                "confidence_threshold": self.confidence_threshold,
                "processing_time": processing_time,
                "annotated_image_path": annotated_image_path,
                "image_info": {
                    "path": image_path,
                    "dimensions": {
                        "width": image.shape[1],
                        "height": image.shape[0]
                    }
                }
            }
            
            return result_data
            
        except Exception as e:
            print(f"Detection error: {e}")
            return {
                "detected_objects": [],
                "total_drones": 0,
                "confidence_threshold": self.confidence_threshold,
                "processing_time": 0,
                "error": str(e),
                "annotated_image_path": None
            }

def main():
    parser = argparse.ArgumentParser(description='Drone Detection using YOLO')
    parser.add_argument('--source', required=True, help='Source image path')
    parser.add_argument('--weights', required=True, help='YOLO model weights path')
    parser.add_argument('--output', required=True, help='Output JSON file path')
    parser.add_argument('--output-image', help='Output annotated image path')
    parser.add_argument('--conf', type=float, default=0.5, help='Confidence threshold')
    
    args = parser.parse_args()
    
    # 检查文件是否存在
    if not Path(args.source).exists():
        print(f"Error: Source image not found: {args.source}")
        sys.exit(1)
    
    if not Path(args.weights).exists():
        print(f"Error: Model weights not found: {args.weights}")
        sys.exit(1)
    
    # 创建检测器并运行检测
    detector = DroneDetector(args.weights, args.conf)
    result = detector.detect(args.source, args.output_image)
    
    # 保存结果到JSON文件
    try:
        with open(args.output, 'w', encoding='utf-8') as f:
            json.dump(result, f, indent=2, ensure_ascii=False)
        print(f"Detection completed. Results saved to {args.output}")
        if args.output_image and result.get('annotated_image_path'):
            print(f"Annotated image saved to {args.output_image}")
        print(f"Found {result['total_drones']} drone(s)")
    except Exception as e:
        print(f"Error saving results: {e}")
        sys.exit(1)

if __name__ == "__main__":
    main()