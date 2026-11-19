import winston from "winston";
import DailyRotateFile from "winston-daily-rotate-file";

// Format log: timestamp + level + message + metadata
const logFormat = winston.format.printf(({ timestamp, level, message, stack, ...meta }) => {
    let metaString = "";
    if (meta && Object.keys(meta).length) {
        metaString = JSON.stringify(meta);
    }
    return `${timestamp} [${level.toUpperCase()}]: ${stack || message} ${metaString}`;
});

const logger = winston.createLogger({
    level: "info",
    format: winston.format.combine(
        winston.format.timestamp({ format: "YYYY-MM-DD HH:mm:ss" }),
        winston.format.errors({ stack: true }),
        winston.format.metadata({ fillExcept: ["message", "level", "timestamp", "label"] }),
        logFormat
    ),
    transports: [
        new winston.transports.Console({
            format: winston.format.combine(
                winston.format.colorize(),
                logFormat
            )
        }),
        new DailyRotateFile({
            dirname: "logs",
            filename: "app-%DATE%.log",
            datePattern: "YYYY-MM-DD",
            zippedArchive: true,
            maxSize: "20m",
            maxFiles: "14d"
        })
    ]
});

export default logger;
