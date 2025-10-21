class IndexController {
    public getIndex(req, res) {
        res.send("Welcome to the Index!");
    }

    public getAbout(req, res) {
        res.send("About this application.");
    }

    // Add more route handling methods as needed
}

export default IndexController;