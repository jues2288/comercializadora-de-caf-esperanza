import serial
import mysql.connector
from datetime import datetime

# --- CONFIGURACIÓN DE LA BÁSCULA ---
PUERTO = 'COM3'      # cambia según el puerto de tu báscula (ej. COM4 o /dev/ttyUSB0 en Linux)
BAUDIOS = 9600       # velocidad de transmisión RS232
# -----------------------------------

# Conexión a la báscula
ser = serial.Serial(PUERTO, BAUDIOS, timeout=1)

# Conexión a la base de datos MySQL
conn = mysql.connector.connect(
    host='localhost',
    user='root',
    password='',
    database='inventario_multisede'
)
cursor = conn.cursor()

print("✅ Conectado a la báscula NABA. Esperando lectura de peso...\n")

while True:
    linea = ser.readline().decode(errors='ignore').strip()
    if linea:
        try:
            peso = float(linea)
            print(f"⚖️ Peso detectado: {peso} kg")

            # Datos del comprador
            cedula = input("Cédula: ").strip()
            nombre = input("Nombre: ").strip()
            apellido = input("Apellido: ").strip()
            tipo = input("Tipo de café (P1, R, ST1, ST2, Cacao): ").strip().upper()

            # Valor por kilo
            valor_kilo = float(input("Valor por kilo ($): "))
            total = peso * valor_kilo

            # Mostrar resumen
            print("\n📋 Resumen de compra:")
            print(f"  - Nombre: {nombre} {apellido}")
            print(f"  - Cédula: {cedula}")
            print(f"  - Tipo: {tipo}")
            print(f"  - Peso: {peso} kg")
            print(f"  - Valor/kg: ${valor_kilo:,.2f}")
            print(f"  - Total: ${total:,.2f}")

            confirmar = input("\n¿Confirmar registro? (s/n): ").lower()
            if confirmar == 's':
                cursor.execute("""
                    INSERT INTO compras_cafe (cedula, nombre, apellido, tipo_cafe, peso, valor_kilo, total, fecha)
                    VALUES (%s, %s, %s, %s, %s, %s, %s, NOW())
                """, (cedula, nombre, apellido, tipo, peso, valor_kilo, total))
                conn.commit()
                print("✅ Registro guardado correctamente.\n")
            else:
                print("❌ Registro cancelado.\n")

        except ValueError:
            print("⚠️ Dato no válido recibido desde la báscula:", linea)
        except Exception as e:
            print("❌ Error al registrar los datos:", e)
