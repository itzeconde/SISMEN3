from flask import Flask, request, redirect, render_template, url_for
import mysql.connector

app = Flask(__name__)

def conectar():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="sismen.2"
    )

@app.route("/FormularioP")
def formulario_paciente():
    return render_template("FormularioP.html")

@app.route("/registrar", methods=["POST"])
def registrar():
    try:
        nombre = request.form.get("nombre")
        ap_pat = request.form.get("ap_pat")
        ap_mat = request.form.get("ap_mat")
        f_naci = request.form.get("f_naci")
        edad = request.form.get("edad")
        sexo = request.form.get("sexo")
        telefono = request.form.get("telefono")
        alergias = request.form.get("alergias", "")
        tip_san = request.form.get("tip_san")

        conexion = conectar()
        cursor = conexion.cursor()
        sql = """INSERT INTO paciente 
                 (nombre, ap_pat, ap_mat, f_naci, edad, sexo, telefono, alergias, tip_san)
                 VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)"""
        datos = (nombre, ap_pat, ap_mat, f_naci, edad, sexo, telefono, alergias, tip_san)
        cursor.execute(sql, datos)
        conexion.commit()
        cursor.close()
        conexion.close()

        return redirect(url_for("FormularioP", exito=1))

    except Exception as e:
        return f"❌ Error al registrar: {str(e)}"

if __name__ == "__main__":
    app.run(debug=True)
