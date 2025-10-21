import express from 'express';
import { IndexController } from './controllers/index';
import { Service } from './services/index';

const app = express();
const port = process.env.PORT || 3000;

app.use(express.json());

const indexController = new IndexController();
app.use('/api', indexController.router);

app.listen(port, () => {
    console.log(`Server is running on http://localhost:${port}`);
});