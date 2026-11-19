import fs from "fs";
import path from "path";
import crypto from "crypto";
import { fileURLToPath } from "url";
import { v4 as uuidv4 } from "uuid";
import { SECRET_KEY } from "../config/index.js";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const filePath = path.join(__dirname, "../../device_id.enc");

// Fungsi enkripsi
function encrypt(text) {
    const iv = crypto.randomBytes(16);
    const cipher = crypto.createCipheriv("aes-256-cbc", Buffer.from(SECRET_KEY, "utf8"), iv);
    let encrypted = cipher.update(text, "utf8", "hex");
    encrypted += cipher.final("hex");
    return iv.toString("hex") + ":" + encrypted;
}

// Fungsi dekripsi
function decrypt(text) {
    const [ivHex, encrypted] = text.split(":");
    const iv = Buffer.from(ivHex, "hex");
    const decipher = crypto.createDecipheriv("aes-256-cbc", Buffer.from(SECRET_KEY, "utf8"), iv);
    let decrypted = decipher.update(encrypted, "hex", "utf8");
    decrypted += decipher.final("utf8");
    return decrypted;
}

// Fungsi utama untuk mendapatkan device ID
export function getDeviceId() {
    if (fs.existsSync(filePath)) {
        const encryptedId = fs.readFileSync(filePath, "utf8");
        try {
            return decrypt(encryptedId);
        } catch (err) {
            // Jika gagal dekripsi, buat ID baru
            const id = uuidv4();
            fs.writeFileSync(filePath, encrypt(id));
            return id;
        }
    } else {
        const id = uuidv4();
        fs.writeFileSync(filePath, encrypt(id));
        return id;
    }
}