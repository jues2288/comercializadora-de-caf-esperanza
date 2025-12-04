import tkinter as tk
from tkinter import messagebox
import mysql.connector

def guardar_datos():
    cedula = entry_cedula.get()
    nombre = entry_nombre.get()
    apellido = entry_apellido.get()
    tipo_cafe = entry_tipo_cafe.get()
    peso = entry_peso.get()
    valor_kilo = entry_valor_kilo.get()
    total = entry_total.get()
    
    try:
        conn = mysql.connector.connect(
            host="localhost",
            user="root",        # Cambia por tu usuario
            password="", # Cambia por tu contraseña
            database="inventario_multisede"
        )
        cursor = conn.cursor()
        sql = """
        INSERT INTO compras_cafe 
        (cedula, nombre, apellido, tipo_cafe, peso, valor_kilo, total, fecha, sede_id)
        VALUES (%s, %s, %s, %s, %s, %s, %s, NOW(), 1)
        """
        val = (cedula, nombre, apellido, tipo_cafe, peso, valor_kilo, total)
        cursor.execute(sql, val)
        conn.commit()
        messagebox.showinfo("Éxito", "Datos guardados correctamente")
        cursor.close()
        conn.close()
    except Exception as e:
        messagebox.showerror("Error", f"No se pudo guardar: {e}")

root = tk.Tk()
root.title("Guardar Compra de Cafe")

tk.Label(root, text="Cédula").grid(row=0, column=0)
entry_cedula = tk.Entry(root)
entry_cedula.grid(row=0, column=1)

tk.Label(root, text="Nombre").grid(row=1, column=0)
entry_nombre = tk.Entry(root)
entry_nombre.grid(row=1, column=1)

tk.Label(root, text="Apellido").grid(row=2, column=0)
entry_apellido = tk.Entry(root)
entry_apellido.grid(row=2, column=1)

tk.Label(root, text="Tipo Café").grid(row=3, column=0)
entry_tipo_cafe = tk.Entry(root)
entry_tipo_cafe.grid(row=3, column=1)

tk.Label(root, text="Peso").grid(row=4, column=0)
entry_peso = tk.Entry(root)
entry_peso.grid(row=4, column=1)

tk.Label(root, text="Valor Kilo").grid(row=5, column=0)
entry_valor_kilo = tk.Entry(root)
entry_valor_kilo.grid(row=5, column=1)

tk.Label(root, text="Total").grid(row=6, column=0)
entry_total = tk.Entry(root)
entry_total.grid(row=6, column=1)

tk.Button(root, text="Guardar", command=guardar_datos).grid(row=7, column=0, columnspan=2)

root.mainloop()
