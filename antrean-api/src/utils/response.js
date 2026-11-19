const logger = require("./logger");

exports.success = (data = null, message = 'Ok', code = 200) => {
    logger.info(message, {
        code,
        response: data,
    });
    
    const res = {};
    if (data !== null && data !== undefined) {
        res.response = data;
    }
    res.metadata = { message, code };

    return res;
};

exports.error = (message = "Error", code = 500, err = null) => {
    logger.error(message, {
        code,
        error: err?.message,
        stack: err?.stack,
    });

    return {
        metadata: {
            message,
            code
        }
    };
};