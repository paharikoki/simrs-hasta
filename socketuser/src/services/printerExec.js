import { exec } from "child_process";
import os from "os";

export async function getPrintersName() {
    return new Promise((resolve, reject) => {
        const platform = os.platform();

        if (platform === "win32") {
        // Windows pakai wmic
        exec("wmic printer get name", (err, stdout) => {
            if (err) return reject(err);
            const printers = stdout
            .split("\n")
            .slice(1) // buang header
            .map(line => line.trim())
            .filter(line => line.length > 0);
            resolve(printers);
        });
        } else {
        // Linux pakai lpstat
        exec("lpstat -p -d", (err, stdout) => {
            if (err) return reject(err);
            const printers = stdout
            .split("\n")
            .filter(line => line.startsWith("printer"))
            .map(line => line.split(" ")[1]);
            resolve(printers);
        });
        }
    });
}