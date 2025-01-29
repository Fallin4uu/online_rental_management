from flask import Flask, render_template, request, redirect
import mysql.connector
from mysql.connector import Error

app = Flask(__name__)

# Database connection
def create_connection():
    try:
        connection = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="logindb"
        )
        return connection
    except Error as e:
        print(f"Error: {e}")
        return None

@app.route("/")
def home():
    return render_template("login2.html")

@app.route("login2.html", methods=["POST"])
def login():
    email = request.form.get("email")
    password = request.form.get("password")
    
    connection = create_connection()
    if connection:
        try:
            cursor = connection.cursor(dictionary=True)
            query = "SELECT * FROM users WHERE email = %s AND password = %s"
            cursor.execute(query, (email, password))
            result = cursor.fetchone()
            if result:
                return f"<h2>Welcome! Login successful.</h2>"
            else:
                return "<h2>Invalid email or password. <a href='login2.html'>Try again</a>.</h2>"
        except Error as e:
            print(f"Database error: {e}")
            return "<h2>An error occurred. Please try again later.</h2>"
        finally:
            cursor.close()
            connection.close()
    else:
        return "<h2>Unable to connect to the database. Please try again later.</h2>"

if __name__ == "__main__":
    app.run(debug=True)
