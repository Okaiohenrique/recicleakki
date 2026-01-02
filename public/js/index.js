import express from "express";
import session from "express-session";
import cors from "cors";

import routes from "./src/routes.js";

import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const server = express();

server.use(express.static(path.join(__dirname, "src", "public")));
server.use(express.json());
server.use(express.urlencoded({ extended: true }));
server.use(cors());

server.use(session({
    secret: process.env.SESSION_SECRET,
    resave: false,
    saveUninitialized: false,
    cookie: {
        maxAge: 60 * 60 * 1000
    }
}));

server.use(routes);

server.listen(3306, () => console.log("Running server on port 3306!"));