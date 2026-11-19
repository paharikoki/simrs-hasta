import 'dotenv/config';
import { getDeviceId } from '../utils/deviceId.js';
import crypto from "crypto";

const key = process.env.SECRET_KEY || 'socketantrean-rshasta';
export const SECRET_KEY = crypto.createHash("sha256").update(key).digest(); // 32 bytes
export const DEVICE_ID = getDeviceId();
export const SOCKET_URL = process.env.SOCKET_URL || 'http://localhost:3012';