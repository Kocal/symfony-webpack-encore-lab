module.exports = {
    "presets": [
        [
            require.resolve("@babel/preset-env"),
            {
                "modules": false,
                "useBuiltIns": "usage",
                "corejs": "3.38"
            }
        ]
    ],
    "plugins": []
}
