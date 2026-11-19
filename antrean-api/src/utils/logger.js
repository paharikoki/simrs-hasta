const winston = require("winston");
const DailyRotateFile = require("winston-daily-rotate-file");
const { randomUUID: uuidv4 } = require("crypto");

const logFormat = winston.format.printf(({ level, message, timestamp, trace_id, metadata }) => {
    const stack = metadata?.stack;
    const metaString = metadata ? JSON.stringify(metadata) : "";
    return `${timestamp} [${level.toUpperCase()}] [TRACE_ID: ${trace_id}] : ${stack || message} | META: ${metaString}`;
});

module.exports = winston.createLogger({
    level: "info",
    format: winston.format.combine(
        winston.format.timestamp({ format: "YYYY-MM-DD HH:mm:ss" }),
        winston.format((info) => {
            info.trace_id = info.trace_id || uuidv4();
            return info;
        })(),
        winston.format.metadata({ fillExcept: ["message", "level", "timestamp", "trace_id"] }),
        logFormat
    ),
    transports: [
        new DailyRotateFile({
            dirname: "logs",
            filename: "info-%DATE%.log",
            datePattern: "YYYY-MM-DD",
            level: "info",
            zippedArchive: true,
            maxSize: "20m",
            maxFiles: "14d"
        }),
        new DailyRotateFile({
            dirname: "logs",
            filename: "error-%DATE%.log",
            datePattern: "YYYY-MM-DD",
            level: "error",
            zippedArchive: true,
            maxSize: "20m",
            maxFiles: "30d"
        }),
        new winston.transports.Console({
            format: winston.format.combine(
                winston.format.colorize(),
                logFormat
            )
        }),
    ]
});